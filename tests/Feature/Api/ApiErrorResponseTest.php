<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiErrorResponseTest extends TestCase
{
    use RefreshDatabase;

    public function test_validation_error_returns_standard_json(): void
    {
        $this->postJson('/api/login', [])
            ->assertUnprocessable()
            ->assertJson([
                'success' => false,
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'errors',
            ]);
    }

    public function test_missing_api_token_returns_standard_json(): void
    {
        $this->getJson('/api/pts')
            ->assertUnauthorized()
            ->assertExactJson([
                'success' => false,
                'message' => 'Bạn chưa đăng nhập hoặc phiên đăng nhập đã hết hạn.',
            ]);
    }

    public function test_unknown_api_route_returns_standard_json_404(): void
    {
        $this->getJson('/api/route-that-does-not-exist')
            ->assertNotFound()
            ->assertExactJson([
                'success' => false,
                'message' => 'Không tìm thấy dữ liệu yêu cầu.',
            ]);
    }

    public function test_web_unknown_route_keeps_html_not_found_behavior(): void
    {
        $this->get('/route-that-does-not-exist')
            ->assertNotFound()
            ->assertHeader('Content-Type', 'text/html; charset=UTF-8');
    }
}
