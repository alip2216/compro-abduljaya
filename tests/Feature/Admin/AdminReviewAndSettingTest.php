<?php

namespace Tests\Feature\Admin;

use App\Models\Review;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminReviewAndSettingTest extends TestCase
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

    public function test_admin_can_approve_reject_and_create_manual_review(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $pending = Review::create([
            'customer_name' => 'Ibu Sari',
            'service_label' => 'Gulung Dinamo',
            'rating' => 5,
            'comment' => 'Dinamo kembali normal dan tidak berisik.',
        ]);

        $this->assertNull($pending->reviewed_at);

        $this->from(route('admin.reviews.index'))
            ->patch(route('admin.reviews.approve', $pending))
            ->assertRedirect(route('admin.reviews.index'));

        $pending->refresh();
        $this->assertSame('approved', $pending->status);
        $this->assertNotNull($pending->reviewed_at);

        $this->from(route('admin.reviews.index'))
            ->patch(route('admin.reviews.reject', $pending))
            ->assertRedirect(route('admin.reviews.index'));

        $pending->refresh();
        $this->assertSame('rejected', $pending->status);
        $this->assertNotNull($pending->reviewed_at);

        // Tambah testimoni manual via admin
        $this->post(route('admin.reviews.manual'), [
            'customer_name' => 'Pak Joko',
            'service_label' => 'Instalasi Toren',
            'rating' => 5,
            'comment' => 'Pemasangan pipa dan radar sangat rapi.',
            'photo' => UploadedFile::fake()->image('pelanggan.jpg', 900, 900),
        ])->assertRedirect(route('admin.reviews.index', ['status' => 'approved']));

        $manual = Review::where('customer_name', 'Pak Joko')->firstOrFail();
        $this->assertSame('admin_manual', $manual->source);
        $this->assertSame('approved', $manual->status);
        $this->assertNotNull($manual->reviewed_at);
        $this->assertNotNull($manual->photo_path);
        $this->assertStringStartsWith('reviews/', $manual->photo_path);
        $this->assertStringEndsWith('.webp', $manual->photo_path);
        Storage::disk('public')->assertExists($manual->photo_path);

        // Hapus testimoni -> file foto ikut terhapus
        $photoPath = $manual->photo_path;
        $this->from(route('admin.reviews.index'))
            ->delete(route('admin.reviews.destroy', $manual))
            ->assertRedirect(route('admin.reviews.index'));

        $this->assertDatabaseMissing('reviews', ['id' => $manual->id]);
        Storage::disk('public')->assertMissing($photoPath);
    }

    public function test_settings_rejects_non_google_maps_embed_url_and_saves_allowlisted_keys(): void
    {
        Storage::fake('public');
        $this->actingAsAdmin();

        $basePayload = [
            'site_name' => 'ABDUL JAYA Service Kelapa Gading',
            'tagline' => 'Servis Pompa Air & Sumur Bor',
            'whatsapp_number' => '6281234567890',
            'phone_e164' => '+6281234567890',
            'email' => 'kontak@abduljayaservice.com',
            'address' => 'Jl. Boulevard Raya, Kelapa Gading',
            'service_area' => 'Kelapa Gading, Jakarta Utara',
            'operating_hours' => '07.00 - 21.00 WIB',
            'meta_title' => 'ABDUL JAYA Service',
            'meta_description' => 'Servis pompa air terpercaya.',
            'google_maps_url' => 'https://maps.google.com/?q=Kelapa+Gading',
        ];

        // Domain selain Google Maps resmi harus ditolak
        $badResponse = $this->from(route('admin.settings.edit'))->put(route('admin.settings.update'), [
            ...$basePayload,
            'google_maps_embed_url' => 'https://evil.example.com/maps/embed?pb=123',
        ]);

        $badResponse->assertRedirect(route('admin.settings.edit'));
        $badResponse->assertSessionHasErrors('google_maps_embed_url');

        // URL resmi + key non-allowlist + og_image
        $goodResponse = $this->put(route('admin.settings.update'), [
            ...$basePayload,
            'google_maps_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12',
            'og_image' => UploadedFile::fake()->image('og.png', 1200, 630),
            'injected_secret_key' => 'tidak-boleh-tersimpan',
        ]);

        $goodResponse->assertRedirect(route('admin.settings.edit'));

        $this->assertSame('6281234567890', Setting::getValue('whatsapp_number'));
        $this->assertSame('https://www.google.com/maps/embed?pb=!1m18!1m12', Setting::getValue('google_maps_embed_url'));
        $this->assertNull(Setting::getValue('injected_secret_key'));

        $ogPath = Setting::getValue('og_image');
        $this->assertNotNull($ogPath);
        $this->assertStringStartsWith('settings/', $ogPath);
        $this->assertStringEndsWith('.webp', $ogPath);
        Storage::disk('public')->assertExists($ogPath);
    }
}
