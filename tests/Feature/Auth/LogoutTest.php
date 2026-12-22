<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_admin_can_logout(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this
            ->actingAs($admin)
            ->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertGuest('web');

        $this->get('/admin')
            ->assertRedirect(route('login'));
    }

    public function test_logout_requires_post(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this
            ->actingAs($admin)
            ->get('/logout')
            ->assertStatus(405);
    }
}
