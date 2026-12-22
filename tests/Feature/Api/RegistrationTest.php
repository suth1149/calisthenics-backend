<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_app_user_can_register_and_is_stored_in_users_table(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'App User',
            'email' => 'app-user@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('user.email', 'app-user@example.com')
            ->assertJsonPath('user.role', 'user')
            ->assertJsonPath('user.is_active', true)
            ->assertJsonStructure(['token', 'user']);

        $this->assertDatabaseHas('users', [
            'name' => 'App User',
            'email' => 'app-user@example.com',
            'role' => 'user',
            'is_active' => true,
        ]);

        $this->assertNotSame('secret123', User::where('email', 'app-user@example.com')->firstOrFail()->password);
    }

    public function test_app_registration_requires_a_name_and_matching_password(): void
    {
        $this->postJson('/api/register', [
            'email' => 'invalid@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'different',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'password']);
    }
}
