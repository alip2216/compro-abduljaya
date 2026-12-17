<?php

namespace Tests\Feature\Admin;

use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthAndAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_login_and_register_routes_return_404(): void
    {
        $this->get('/login')->assertNotFound();
        $this->get('/register')->assertNotFound();
    }

    public function test_guest_is_redirected_to_admin_login_for_all_admin_pages(): void
    {
        $routes = [
            '/admin/dashboard',
            '/admin/services',
            '/admin/services/create',
            '/admin/projects',
            '/admin/projects/create',
            '/admin/reviews',
            '/admin/faqs',
            '/admin/faqs/create',
            '/admin/settings',
        ];

        foreach ($routes as $uri) {
            $this->get($uri)->assertRedirect(route('admin.login'));
        }
    }

    public function test_non_admin_user_cannot_login_or_access_dashboard(): void
    {
        $user = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => Hash::make('RahasiaKuat123!'),
        ]);

        $response = $this->from(route('admin.login'))->post(route('admin.login.submit'), [
            'email' => 'customer@example.com',
            'password' => 'RahasiaKuat123!',
        ]);

        $response->assertRedirect(route('admin.login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();

        // Pastikan GET /admin tidak redirect loop saat sesi non-admin masuk
        $this->actingAs($user)
            ->get(route('admin.login'))
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

        $this->assertGuest();
    }

    public function test_valid_admin_can_login_view_dashboard_and_logout(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Abdul Jaya',
            'email' => 'admin@abduljayaservice.com',
            'password' => Hash::make('RahasiaAdmin123!'),
        ]);
        $admin->is_admin = true;
        $admin->save();

        Service::create([
            'title' => 'Servis Pompa Air',
            'slug' => 'servis-pompa-air',
            'short_description' => 'Perbaikan pompa air panggilan.',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Review::create([
            'customer_name' => 'Pak Hendra',
            'service_label' => 'Servis Pompa',
            'rating' => 5,
            'comment' => 'Pekerjaan cepat dan rapi.',
        ]);

        $loginResponse = $this->post(route('admin.login.submit'), [
            'email' => 'admin@abduljayaservice.com',
            'password' => 'RahasiaAdmin123!',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $dashboardResponse = $this->get(route('admin.dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $dashboardResponse->assertSee('<meta name="robots" content="noindex, nofollow">', false);
        $dashboardResponse->assertSee('Pak Hendra');

        $logoutResponse = $this->post(route('admin.logout'));
        $logoutResponse->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }
}
