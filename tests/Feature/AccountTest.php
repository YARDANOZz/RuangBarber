<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::where('username', 'admin')->firstOrFail();
    }

    public function test_account_page_renders(): void
    {
        $this->actingAs($this->admin)->get('/account')
            ->assertOk()
            ->assertSee('Profil Akun')
            ->assertSee('Ganti Password');
    }

    public function test_user_can_update_profile(): void
    {
        $response = $this->actingAs($this->admin)->put('/account/profile', [
            'full_name' => 'Admin Baru',
            'username' => 'adminbaru',
        ]);

        $response->assertRedirect(route('account.edit'));
        $response->assertSessionHas('success');

        $this->admin->refresh();
        $this->assertSame('Admin Baru', $this->admin->full_name);
        $this->assertSame('adminbaru', $this->admin->username);
    }

    public function test_profile_cannot_use_username_taken_by_other_account(): void
    {
        $this->actingAs($this->admin)->from('/account')->put('/account/profile', [
            'full_name' => 'Admin Ruang Barber',
            'username' => 'kapster',
        ])->assertSessionHasErrors('username');

        $this->assertSame('admin', $this->admin->fresh()->username);
    }

    public function test_profile_rejects_invalid_username_characters(): void
    {
        $this->actingAs($this->admin)->from('/account')->put('/account/profile', [
            'full_name' => 'Admin Ruang Barber',
            'username' => 'admin baru!',
        ])->assertSessionHasErrors('username');
    }

    public function test_user_can_update_password_with_correct_current_password(): void
    {
        $response = $this->actingAs($this->admin)->put('/account/password', [
            'current_password' => 'admin123',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ]);

        $response->assertRedirect(route('account.edit'));
        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('newsecret123', $this->admin->fresh()->password_hash));

        $this->post('/logout');
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'newsecret123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_password_update_rejects_wrong_current_password(): void
    {
        $this->actingAs($this->admin)->from('/account')->put('/account/password', [
            'current_password' => 'salah',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('admin123', $this->admin->fresh()->password_hash));
    }

    public function test_password_update_requires_confirmation_and_minimum_length(): void
    {
        $this->actingAs($this->admin)->from('/account')->put('/account/password', [
            'current_password' => 'admin123',
            'password' => '123',
            'password_confirmation' => '456',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('admin123', $this->admin->fresh()->password_hash));
    }
}
