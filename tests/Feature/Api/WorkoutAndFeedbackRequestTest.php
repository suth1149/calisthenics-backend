<?php

namespace Tests\Feature\Api;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkoutAndFeedbackRequestTest extends TestCase
{
    use RefreshDatabase;

    private function tokenFor(User $user): array
    {
        $plainToken = Str::random(64);
        ApiToken::query()->create([
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays(30),
        ]);

        return ['Authorization' => 'Bearer '.$plainToken];
    }

    public function test_workout_log_validation_returns_vietnamese_json_errors(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $this->withHeaders($this->tokenFor($user))
            ->postJson('/api/workout-logs', [])
            ->assertUnprocessable()
            ->assertJson([
                'success' => false,
                'message' => 'Thiếu thông tin người dùng.',
            ])
            ->assertJsonValidationErrors(['user_id', 'exercise_id', 'sets_data']);
    }

    public function test_feedback_validation_returns_vietnamese_json_errors(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $this->withHeaders($this->tokenFor($user))
            ->postJson('/api/feedbacks', [])
            ->assertUnprocessable()
            ->assertJson([
                'success' => false,
            ])
            ->assertJsonValidationErrors(['type', 'title', 'content']);
    }
}
