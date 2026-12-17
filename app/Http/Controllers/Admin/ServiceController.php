<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreServiceRequest;
use App\Http\Requests\Admin\UpdateServiceRequest;
use App\Models\Service;
use App\Services\SecureImageService;
use App\Support\SlugGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->withCount('projects')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        $service = new Service([
            'is_active' => true,
            'sort_order' => ((int) Service::max('sort_order')) + 1,
        ]);

        return view('admin.services.form', compact('service'));
    }

    public function store(StoreServiceRequest $request, SecureImageService $imageService): RedirectResponse
    {
        $validated = $request->validated();

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $imageService->store($request->file('image'), 'services', 1200);
        }

        Service::create([
            'title' => $validated['title'],
            'slug' => SlugGenerator::unique(Service::class, $validated['slug'] ?? null, $validated['title']),
            'short_description' => $validated['short_description'],
            'description' => $validated['description'] ?? null,
            'icon_class' => $validated['icon_class'] ?? null,
            'image_path' => $imagePath,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(UpdateServiceRequest $request, Service $service, SecureImageService $imageService): RedirectResponse
    {
        $validated = $request->validated();
        $oldImage = $service->image_path;
        $newImage = $oldImage;

        if ($request->hasFile('image')) {
            $newImage = $imageService->store($request->file('image'), 'services', 1200);
        } elseif ($request->boolean('remove_image')) {
            $newImage = null;
        }

        $service->update([
            'title' => $validated['title'],
            'slug' => SlugGenerator::unique(Service::class, $validated['slug'] ?? null, $validated['title'], $service->id),
            'short_description' => $validated['short_description'],
            'description' => $validated['description'] ?? null,
            'icon_class' => $validated['icon_class'] ?? null,
            'image_path' => $newImage,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($oldImage && $oldImage !== $newImage) {
            $imageService->delete($oldImage);
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function toggle(Service $service): RedirectResponse
    {
        $service->update(['is_active' => ! $service->is_active]);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Status keaktifan layanan berhasil diubah.');
    }

    public function destroy(Service $service, SecureImageService $imageService): RedirectResponse
    {
        $imagePath = $service->image_path;
        $service->delete();

        $imageService->delete($imagePath);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
