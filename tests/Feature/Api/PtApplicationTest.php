<?php

namespace Tests\Feature\Api;

use App\Models\ApiToken;
use App\Models\PtApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PtApplicationTest extends TestCase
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

    public function test_user_can_create_and_get_latest_pt_application(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);

        $this->withHeaders($this->tokenFor($user))
            ->postJson('/api/pt-applications', [
                'experience' => '5 years of bodyweight training',
                'goal' => 'Coach beginners',
            ])
            ->assertCreated()
            ->assertJsonPath('application.status', 'pending');

        $this->withHeaders($this->tokenFor($user))
            ->getJson('/api/pt-applications/my')
            ->assertOk()
            ->assertJsonPath('application.status', 'pending');
    }

    public function test_pending_application_is_rejected_for_second_submission(): void
    {
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $headers = $this->tokenFor($user);

        $this->withHeaders($headers)->postJson('/api/pt-applications', [
            'experience' => 'First experience',
            'goal' => 'First goal',
        ])->assertCreated();

        $this->withHeaders($headers)->postJson('/api/pt-applications', [
            'experience' => 'Second experience',
            'goal' => 'Second goal',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('application');
    }

    public function test_admin_can_approve_application_and_change_user_role(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $user = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $application = PtApplication::query()->create([
            'user_id' => $user->id,
            'experience' => 'Bodyweight coaching',
            'goal' => 'Become a certified PT',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch('/admin/pt-applications/'.$application->id.'/approve', [
                'admin_note' => 'Approved',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('pt_applications', [
            'id' => $application->id,
            'status' => 'approved',
            'admin_note' => 'Approved',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'role' => 'pt',
        ]);
    }
}
