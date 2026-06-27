<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_screen_is_accessible(): void
    {
        $adminPath = env('ADMIN_PATH', 'sr-admin');

        $response = $this->get("/{$adminPath}/login");

        $response->assertStatus(200);
    }

    public function test_admin_can_login_with_correct_credentials(): void
    {
        $adminPath = env('ADMIN_PATH', 'sr-admin');

        $user = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->post("/{$adminPath}/login", [
            'email' => 'admin@test.com',
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect();
    }

    public function test_admin_cannot_login_with_wrong_password(): void
    {
        $adminPath = env('ADMIN_PATH', 'sr-admin');

        $user = User::factory()->create([
            'email' => 'admin@test.com',
            'password' => bcrypt('correct-password'),
        ]);

        $this->post("/{$adminPath}/login", [
            'email' => 'admin@test.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }
}
