<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    public function test_admin_can_authenticate_using_login_screen(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@juwuu.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@juwuu.ac.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_editor_can_authenticate_using_login_screen(): void
    {
        $editor = User::factory()->create([
            'email' => 'editor@juwuu.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'editor',
        ]);

        $response = $this->post('/login', [
            'email' => 'editor@juwuu.ac.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($editor);
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_user_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@juwuu.ac.id',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@juwuu.ac.id',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    public function test_login_is_rate_limited_after_too_many_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@juwuu.ac.id',
            'password' => Hash::make('password123'),
        ]);

        for ($i = 0; $i < 6; $i++) {
            $response = $this->post('/login', [
                'email' => 'admin@juwuu.ac.id',
                'password' => 'wrong-password',
            ]);
        }

        $response->assertSessionHasErrors('email');
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertViewIs('admin.users.index');
    }

    public function test_editor_is_forbidden_from_accessing_user_management(): void
    {
        $editor = User::factory()->create([
            'role' => 'editor',
        ]);

        $response = $this->actingAs($editor)->get('/admin/users');

        $response->assertStatus(403);
    }
}
