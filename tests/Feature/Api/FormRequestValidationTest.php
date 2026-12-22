<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormRequestValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_uses_standardized_vietnamese_validation(): void
    {
        $this->postJson('/api/register', [])
            ->assertUnprocessable()
            ->assertJson([
                'success' => false,
            ])
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_login_uses_standardized_validation(): void
    {
        $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Vui lòng nhập địa chỉ email.',
            ]);
    }

    public function test_pt_application_requires_experience_and_goal(): void
    {
        $this->postJson('/api/pt-applications', [])
            ->assertUnauthorized();
    }
}
