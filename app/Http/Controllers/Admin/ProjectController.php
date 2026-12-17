<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProjectRequest;
use App\Http\Requests\Admin\UpdateProjectRequest;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Services\SecureImageService;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::query()
            ->with('service')
            ->withCount('images')
            ->latest('completed_at')
            ->latest('id')
            ->paginate(12);

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        $project = new Project([
            'is_published' => true,
            'completed_at' => now(),
        ]);

        $services = Service::query()->orderBy('sort_order')->orderBy('title')->get();

        return view('admin.projects.form', compact('project', 'services'));
    }

    public function store(StoreProjectRequest $request, SecureImageService $imageService): RedirectResponse
    {
        $validated = $request->validated();
        $storedPaths = [];

        try {
            $coverPath = $imageService->store($request->file('cover_image'), 'projects', 1200);
            $storedPaths[] = $coverPath;

            $galleryFiles = $request->file('gallery_images', []);
            $galleryAlts = $validated['gallery_alts'] ?? [];
            $galleryEntries = [];

            foreach ($galleryFiles as $index => $file) {
                $path = $imageService->store($file, 'projects', 1200);
                $storedPaths[] = $path;
                $customAlt = isset($galleryAlts[$index]) ? trim((string) $galleryAlts[$index]) : '';

                $galleryEntries[] = [
                    'image_path' => $path,
                    'alt_text' => $customAlt !== '' ? $customAlt : $validated['title'].' — Dokumentasi '.($index + 1),
                    'sort_order' => $index + 1,
                ];
            }

            DB::transaction(function () use ($validated, $request, $coverPath, $galleryEntries): void {
                $project = Project::create([
                    'service_id' => $validated['service_id'] ?? null,
                    'title' => $validated['title'],
                    'slug' => SlugGenerator::unique(Project::class, $validated['slug'] ?? null, $validated['title']),
                    'location' => $validated['location'],
                    'client_name' => $validated['client_name'] ?? null,
                    'completed_at' => $validated['completed_at'] ?? null,
                    'description' => $validated['description'],
                    'cover_image' => $coverPath,
                    'cover_alt' => $validated['cover_alt'],
                    'meta_title' => $validated['meta_title'] ?? null,
                    'meta_description' => $validated['meta_description'] ?? null,
                    'is_published' => $request->boolean('is_published'),
                ]);

                if ($galleryEntries !== []) {
                    $project->images()->createMany($galleryEntries);
                }
            });
        } catch (Throwable $exception) {
            foreach ($storedPaths as $path) {
                $imageService->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Proyek portofolio berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        $project->load('images');
        $services = Service::query()->orderBy('sort_order')->orderBy('title')->get();

        return view('admin.projects.form', compact('project', 'services'));
    }

    public function update(UpdateProjectRequest $request, Project $project, SecureImageService $imageService): RedirectResponse
    {
        $validated = $request->validated();
        $oldCover = $project->cover_image;
        $newCover = $oldCover;
        $newlyStoredPaths = [];

        try {
            if ($request->hasFile('cover_image')) {
                $newCover = $imageService->store($request->file('cover_image'), 'projects', 1200);
                $newlyStoredPaths[] = $newCover;
            }

            $galleryFiles = $request->file('gallery_images', []);
            $galleryAlts = $validated['gallery_alts'] ?? [];
            $nextSort = ((int) $project->images()->max('sort_order')) + 1;
            $newGalleryEntries = [];

            foreach ($galleryFiles as $index => $file) {
                $path = $imageService->store($file, 'projects', 1200);
                $newlyStoredPaths[] = $path;
                $customAlt = isset($galleryAlts[$index]) ? trim((string) $galleryAlts[$index]) : '';

                $newGalleryEntries[] = [
                    'image_path' => $path,
                    'alt_text' => $customAlt !== '' ? $customAlt : $validated['title'].' — Dokumentasi '.($nextSort + $index),
                    'sort_order' => $nextSort + $index,
                ];
            }

            DB::transaction(function () use ($project, $validated, $request, $newCover, $newGalleryEntries): void {
                $project->update([
                    'service_id' => $validated['service_id'] ?? null,
                    'title' => $validated['title'],
                    'slug' => SlugGenerator::unique(Project::class, $validated['slug'] ?? null, $validated['title'], $project->id),
                    'location' => $validated['location'],
                    'client_name' => $validated['client_name'] ?? null,
                    'completed_at' => $validated['completed_at'] ?? null,
                    'description' => $validated['description'],
                    'cover_image' => $newCover,
                    'cover_alt' => $validated['cover_alt'],
                    'meta_title' => $validated['meta_title'] ?? null,
                    'meta_description' => $validated['meta_description'] ?? null,
                    'is_published' => $request->boolean('is_published'),
                ]);

                $existingEdits = $validated['existing_images'] ?? [];
                foreach ($existingEdits as $imageId => $attrs) {
                    $project->images()
                        ->whereKey((int) $imageId)
                        ->update([
                            'alt_text' => $attrs['alt_text'],
                            'sort_order' => (int) ($attrs['sort_order'] ?? 0),
                        ]);
                }

                if ($newGalleryEntries !== []) {
                    $project->images()->createMany($newGalleryEntries);
                }
            });
        } catch (Throwable $exception) {
            foreach ($newlyStoredPaths as $path) {
                $imageService->delete($path);
            }

            throw $exception;
        }

        if ($oldCover && $oldCover !== $newCover) {
            $imageService->delete($oldCover);
        }

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('success', 'Proyek portofolio berhasil diperbarui.');
    }

    public function destroyImage(Project $project, ProjectImage $image, SecureImageService $imageService): RedirectResponse
    {
        if ((int) $image->project_id !== (int) $project->id) {
            abort(404);
        }

        $imagePath = $image->image_path;
        $image->delete();
        $imageService->delete($imagePath);

        return redirect()
            ->route('admin.projects.edit', $project)
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function destroy(Project $project, SecureImageService $imageService): RedirectResponse
    {
        $pathsToDelete = array_filter([
            $project->cover_image,
            ...$project->images()->pluck('image_path')->all(),
        ]);

        $project->delete();

        foreach ($pathsToDelete as $path) {
            $imageService->delete($path);
        }

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Proyek beserta seluruh foto terkait berhasil dihapus.');
    }
}
