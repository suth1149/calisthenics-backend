<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Exercise;
use App\Models\Feedback;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiWriteTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_returns_user_and_token_but_not_private_user_fields(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ], [
            'Origin' => 'http://localhost:5173',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['user' => ['id', 'email'], 'token'])
            ->assertJsonMissingPath('user.password')
            ->assertJsonMissingPath('user.remember_token')
            ->assertHeader('Access-Control-Allow-Origin', 'http://localhost:5173');

        $this->assertDatabaseHas('api_tokens', [
            'user_id' => $user->id,
            'token_hash' => hash('sha256', $response->json('token')),
        ]);
    }

    public function test_login_returns_401_for_bad_credentials_and_403_for_inactive_accounts(): void
    {
        $user = User::factory()->create([
            'email' => 'member@example.com',
            'password' => 'password',
            'is_active' => false,
        ]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])->assertUnauthorized();

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertForbidden();
    }

    public function test_authenticated_user_can_create_a_workout_log(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'name' => 'Strength',
            'slug' => 'strength',
        ]);
        $exercise = Exercise::create([
            'category_id' => $category->id,
            'created_by' => $user->id,
            'name' => 'Push-up',
        ]);
        $token = $this->loginAndGetToken($user);

        $this->withToken($token)
            ->postJson('/api/workout-logs', [
                'user_id' => $user->id,
                'exercise_id' => $exercise->id,
                'sets_data' => [
                    [
                        'exercise_id' => $exercise->id,
                        'sets' => [
                            ['set_number' => 1, 'reps' => 10],
                        ],
                    ],
                    [
                        'exercise_id' => $exercise->id,
                        'sets' => [
                            ['set_number' => 2, 'reps' => 8],
                        ],
                    ],
                ],
                'total_reps' => 18,
            ])
            ->assertCreated()
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.exercise_id', $exercise->id)
            ->assertJsonPath('data.total_reps', 18)
            ->assertJsonPath('data.total_duration_sec', 0);

        $this->assertDatabaseHas('workout_logs', [
            'user_id' => $user->id,
            'exercise_id' => $exercise->id,
            'total_reps' => 18,
        ]);
    }

    public function test_authenticated_user_can_create_pending_feedback(): void
    {
        $user = User::factory()->create();
        $token = $this->loginAndGetToken($user);

        $this->withToken($token)
            ->postJson('/api/feedbacks', [
                'user_id' => $user->id,
                'type' => 'question',
                'title' => 'Training question',
                'content' => 'How often should I train?',
            ])
            ->assertCreated()
            ->assertJsonPath('data.user_id', $user->id)
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('feedbacks', [
            'user_id' => $user->id,
            'title' => 'Training question',
            'status' => 'pending',
        ]);
    }

    public function test_write_endpoints_require_a_valid_bearer_token(): void
    {
        $this->postJson('/api/feedbacks', [])->assertUnauthorized();
        $this->postJson('/api/workout-logs', [])->assertUnauthorized();
    }

    public function test_api_preflight_allows_local_development_origins(): void
    {
        $origins = [
            'http://localhost:8082',
            'http://127.0.0.1:8082',
            'http://localhost:8081',
            'http://127.0.0.1:8081',
        ];

        foreach ($origins as $origin) {
            $response = $this->call('OPTIONS', '/api/login', [], [], [], [
                'HTTP_ORIGIN' => $origin,
                'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
                'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'authorization,content-type',
            ]);

            $response->assertNoContent()
                ->assertHeader('Access-Control-Allow-Origin', $origin);
        }
    }

    public function test_logout_revokes_token_and_me_returns_401(): void
    {
        $user = User::factory()->create(['is_active' => true]);
        $token = $this->loginAndGetToken($user);

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.id', $user->id);

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_get_workout_logs_returns_only_authenticated_users_logs(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $category = Category::create(['name' => 'Core', 'slug' => 'core']);
        $exercise = Exercise::create([
            'category_id' => $category->id,
            'created_by' => $user->id,
            'name' => 'Plank',
        ]);

        \App\Models\WorkoutLog::create([
            'user_id' => $user->id,
            'exercise_id' => $exercise->id,
            'sets_data' => [['exercise_id' => $exercise->id, 'sets' => 3, 'duration_sec' => 45]],
            'total_reps' => 0,
            'total_duration_sec' => 135,
            'max_weight' => 0,
            'logged_at' => now(),
        ]);

        \App\Models\WorkoutLog::create([
            'user_id' => $other->id,
            'exercise_id' => $exercise->id,
            'sets_data' => [['exercise_id' => $exercise->id, 'sets' => 2, 'duration_sec' => 30]],
            'total_reps' => 0,
            'total_duration_sec' => 60,
            'max_weight' => 0,
            'logged_at' => now(),
        ]);

        $token = $this->loginAndGetToken($user);

        $this->withToken($token)
            ->getJson('/api/workout-logs')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.user_id', $user->id);
    }

    private function loginAndGetToken(User $user): string
    {
        return $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ])->assertOk()->json('token');
    }
}
