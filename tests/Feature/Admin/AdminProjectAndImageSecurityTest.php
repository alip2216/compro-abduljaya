<?php

namespace Tests\Feature\Admin;

use App\Models\Project;
use App\Models\Service;
use App\Models\User;
use App\Services\SecureImageService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Tests\TestCase;

class AdminProjectAndImageSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->create();
        $admin->is_admin = true;
        $admin->save();

        $this->actingAs($admin);

        return $admin;
    }

    public function test_admin_can_create_project_with_webp_cover_and_gallery_and_delete_all_files(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $service = Service::create([
            'title' => 'Pengeboran Sumur',
            'slug' => 'pengeboran-sumur',
            'short_description' => 'Sumur bor dalam.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $response = $this->post(route('admin.projects.store'), [
            'service_id' => $service->id,
            'title' => 'Sumur Bor Residence Kelapa Gading',
            'location' => 'Kelapa Gading Timur',
            'client_name' => 'Bapak Budi',
            'completed_at' => '2026-12-10',
            'description' => 'Pengeboran kedalaman 45 meter dengan casing PVC.',
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 1600, 1000),
            'cover_alt' => 'Hasil pengeboran sumur di Kelapa Gading Timur',
            'is_published' => '1',
            'gallery_images' => [
                UploadedFile::fake()->image('galeri-1.png', 1000, 750),
                UploadedFile::fake()->image('galeri-2.jpg', 1000, 750),
            ],
            'gallery_alts' => [
                'Proses instalasi pipa casing',
                '',
            ],
        ]);

        $response->assertRedirect(route('admin.projects.index'));

        $project = Project::with('images')->firstOrFail();
        $this->assertStringStartsWith('projects/', $project->cover_image);
        $this->assertStringEndsWith('.webp', $project->cover_image);
        Storage::disk('public')->assertExists($project->cover_image);

        $this->assertCount(2, $project->images);
        $this->assertSame('Proses instalasi pipa casing', $project->images[0]->alt_text);
        $this->assertSame('Sumur Bor Residence Kelapa Gading — Dokumentasi 2', $project->images[1]->alt_text);

        $allPaths = [
            $project->cover_image,
            $project->images[0]->image_path,
            $project->images[1]->image_path,
        ];

        foreach ($allPaths as $path) {
            $this->assertStringStartsWith('projects/', $path);
            $this->assertStringEndsWith('.webp', $path);
            Storage::disk('public')->assertExists($path);
        }

        // Hapus satuan foto galeri pertama
        $firstGallery = $project->images[0];
        $this->delete(route('admin.projects.images.destroy', [$project, $firstGallery]))
            ->assertRedirect(route('admin.projects.edit', $project));
        Storage::disk('public')->assertMissing($firstGallery->image_path);
        $this->assertDatabaseMissing('project_images', ['id' => $firstGallery->id]);

        // Hapus proyek -> cover & sisa foto galeri wajib terhapus
        $this->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'));

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing($allPaths[0]);
        Storage::disk('public')->assertMissing($allPaths[2]);
    }

    public function test_fake_php_file_disguised_as_jpg_is_rejected_by_validation_and_service(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $maliciousFile = UploadedFile::fake()->createWithContent(
            'shell.jpg',
            '<?php echo "not-an-image"; ?>'
        );

        $response = $this->from(route('admin.projects.create'))->post(route('admin.projects.store'), [
            'title' => 'Proyek Uji Keamanan',
            'location' => 'Kelapa Gading',
            'description' => 'Menguji penolakan upload file PHP palsu.',
            'cover_image' => $maliciousFile,
            'cover_alt' => 'Alt teks uji',
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.projects.create'));
        $response->assertSessionHasErrors('cover_image');
        $this->assertDatabaseCount('projects', 0);
        $this->assertCount(0, Storage::disk('public')->allFiles());

        // Defense-in-depth: SecureImageService langsung juga wajib menolak file PHP palsu
        $service = app(SecureImageService::class);
        $this->expectException(InvalidArgumentException::class);
        $service->store($maliciousFile, 'projects', 1200);
    }

    public function test_secure_image_service_rejects_path_traversal_on_delete(): void
    {
        Storage::fake('public');
        $service = app(SecureImageService::class);

        $this->assertFalse($service->delete('../.env'));
        $this->assertFalse($service->delete('projects/../../secret.php'));
        $this->assertFalse($service->delete('/etc/passwd'));
    }
}
