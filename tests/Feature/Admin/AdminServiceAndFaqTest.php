<?php

namespace Tests\Feature\Admin;

use App\Models\Faq;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminServiceAndFaqTest extends TestCase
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

    public function test_admin_can_crud_services_with_webp_image_cleanup(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $storeResponse = $this->post(route('admin.services.store'), [
            'title' => 'Servis Pompa Jet Pump',
            'short_description' => 'Perbaikan pompa jet pump Kelapa Gading.',
            'description' => 'Layanan panggilan cepat dan bergaransi.',
            'icon_class' => 'fas fa-tools',
            'sort_order' => 1,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('pompa.jpg', 1400, 900),
        ]);

        $storeResponse->assertRedirect(route('admin.services.index'));

        $service = Service::firstOrFail();
        $this->assertSame('servis-pompa-jet-pump', $service->slug);
        $this->assertNotNull($service->image_path);
        $this->assertStringStartsWith('services/', $service->image_path);
        $this->assertStringEndsWith('.webp', $service->image_path);
        Storage::disk('public')->assertExists($service->image_path);

        $oldImagePath = $service->image_path;

        // Update dengan gambar baru -> gambar lama harus terhapus
        $updateResponse = $this->put(route('admin.services.update', $service), [
            'title' => 'Servis Pompa Jet Pump Update',
            'slug' => 'servis-pompa-jet-pump-update',
            'short_description' => 'Deskripsi singkat diperbarui.',
            'description' => 'Deskripsi lengkap diperbarui.',
            'icon_class' => 'fas fa-cog',
            'sort_order' => 2,
            'is_active' => '1',
            'image' => UploadedFile::fake()->image('pompa-baru.png', 800, 600),
        ]);

        $updateResponse->assertRedirect(route('admin.services.index'));
        $service->refresh();
        $this->assertSame('servis-pompa-jet-pump-update', $service->slug);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($service->image_path);

        // Toggle nonaktif
        $this->patch(route('admin.services.toggle', $service))
            ->assertRedirect(route('admin.services.index'));
        $this->assertFalse($service->fresh()->is_active);

        // Hapus layanan -> gambar ikut terhapus
        $finalImagePath = $service->image_path;
        $this->delete(route('admin.services.destroy', $service))
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseMissing('services', ['id' => $service->id]);
        Storage::disk('public')->assertMissing($finalImagePath);
    }

    public function test_admin_can_crud_faqs(): void
    {
        $this->actingAsAdmin();

        $this->post(route('admin.faqs.store'), [
            'question' => 'Apakah melayani area Kelapa Gading?',
            'answer' => 'Ya, seluruh Kelapa Gading dan sekitarnya.',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('admin.faqs.index'));

        $faq = Faq::firstOrFail();
        $this->assertTrue($faq->is_active);

        $this->put(route('admin.faqs.update', $faq), [
            'question' => 'Apakah ada garansi servis?',
            'answer' => 'Ya, setiap servis bergaransi.',
            'sort_order' => 3,
        ])->assertRedirect(route('admin.faqs.index'));

        $faq->refresh();
        $this->assertSame('Apakah ada garansi servis?', $faq->question);
        $this->assertFalse($faq->is_active);

        $this->patch(route('admin.faqs.toggle', $faq))
            ->assertRedirect(route('admin.faqs.index'));
        $this->assertTrue($faq->fresh()->is_active);

        $this->delete(route('admin.faqs.destroy', $faq))
            ->assertRedirect(route('admin.faqs.index'));
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }
}
