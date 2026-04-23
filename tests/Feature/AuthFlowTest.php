<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function user_can_register_with_username_email_and_password()
    {
        $response = $this->post('/register', [
            'username' => 'adrian',
            'email' => 'adrian@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/projects');

        $this->assertDatabaseHas('users', [
            'username' => 'adrian',
            'email' => 'adrian@example.com',
        ]);

        $this->assertAuthenticated();
    }

    #[Test]
    public function user_can_login_with_valid_credentials()
    {
        $user = User::create([
            'username' => 'adrian',
            'email' => 'adrian@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => 'adrian@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/projects');
        $this->assertAuthenticatedAs($user);
    }

    #[Test]
    public function user_cannot_login_with_invalid_password()
    {
        $user = User::create([
            'username' => 'adrian',
            'email' => 'adrian@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $response = $this->post('/login', [
            'email' => 'adrian@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    #[Test]
    public function guest_cannot_access_dashboard()
    {
        $response = $this->get('/projects');

        $response->assertRedirect('/login');
    }

    #[Test]
    public function authenticated_user_can_access_dashboard()
    {
        $user = User::create([
            'username' => 'adrian',
            'email' => 'adrian@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(), // REQUIRED because dashboard uses 'verified'
        ]);

        $this->actingAs($user);

        $response = $this->get('/projects');

        $response->assertStatus(200);
    }

    #[Test]
    public function user_can_logout()
    {
        $user = User::create([
            'username' => 'adrian',
            'email' => 'adrian@example.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user);

        $response = $this->post('/logout');

        $response->assertRedirect('/projects');
        $this->assertGuest();
    }
}
