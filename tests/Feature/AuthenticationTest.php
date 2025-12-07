<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create([
            'citizen_id' => 'testuser',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        $response = $this->post('/login', [
            'citizen_id' => 'testuser',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create([
            'citizen_id' => 'testuser',
            'password' => Hash::make('password'),
        ]);

        $this->post('/login', [
            'citizen_id' => 'testuser',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }
    
    public function test_admin_is_redirected_to_dashboard(): void
    {
         $admin = User::factory()->create([
            'citizen_id' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'citizen_id' => 'admin',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }
}
