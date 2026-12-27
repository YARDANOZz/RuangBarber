<?php

namespace Tests\Feature;

use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_page_is_accessible_for_guests(): void
    {
        $this->get('/login')->assertOk()->assertSee('Login');
    }

    public function test_guest_is_redirected_from_dashboard_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/master-data')->assertRedirect('/login');
        $this->get('/reports')->assertRedirect('/login');
    }

    public function test_admin_can_login_and_is_redirected_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isAdmin());
        $this->assertSame('Dwi Maulana', auth()->user()->full_name);
    }

    public function test_kapster_can_login_and_is_redirected_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'username' => 'kapster',
            'password' => 'kapster123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isKapster());
    }

    public function test_wrong_password_shows_validation_error(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'admin',
            'password' => 'salah-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'username' => 'admin',
                'password' => 'salah-password',
            ]);
        }

        $response = $this->from('/login')->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertStringContainsString('Terlalu banyak percobaan login', session('errors')->first('username'));
    }

    public function test_kapster_with_inactive_staff_cannot_login(): void
    {
        $staff = Staff::where('staff_name', 'Fajar Nugroho')->firstOrFail();
        $staff->update(['status' => 'inactive']);

        $response = $this->from('/login')->post('/login', [
            'username' => 'kapster',
            'password' => 'kapster123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_authenticated_kapster_with_disabled_staff_is_logged_out_on_dashboard(): void
    {
        $user = User::where('username', 'kapster')->firstOrFail();
        Staff::whereKey($user->id_staff)->update(['status' => 'inactive']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->post('/logout');

        $response->assertRedirect(route('landing'));
        $this->assertGuest();
    }
}
