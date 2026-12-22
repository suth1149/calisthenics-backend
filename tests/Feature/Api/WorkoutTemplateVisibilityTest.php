<?php

namespace Tests\Feature\Api;

use App\Models\ApiToken; use App\Models\PtEnrollment;
use App\Models\User;
use App\Models\WorkoutTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkoutTemplateVisibilityTest extends TestCase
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

    public function test_guest_only_sees_public_templates(): void
    {
        $pt = User::factory()->create(['role' => 'pt']);
        WorkoutTemplate::query()->create([
            'title' => 'Public plan',
            'created_by' => $pt->id,
            'visibility' => 'public',
            'is_active' => true,
        ]);
        WorkoutTemplate::query()->create([
            'title' => 'Private plan',
            'created_by' => $pt->id,
            'visibility' => 'private',
            'is_active' => true,
        ]);

        $this->getJson('/api/workout-templates')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Public plan');
    }

    public function test_inactive_user_cannot_view_private_template(): void
    {
        $pt = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $inactiveStudent = User::factory()->create(['role' => 'user', 'is_active' => false]);

        $private = WorkoutTemplate::query()->create([
            'title' => 'Private PT plan',
            'created_by' => $pt->id,
            'visibility' => 'private',
            'is_active' => true,
        ]);
        $private->assignedUsers()->attach($inactiveStudent->id);
        PtEnrollment::query()->create([
            'student_id' => $inactiveStudent->id,
            'pt_id' => $pt->id,
            'status' => 'active',
            'started_at' => now(),
        ]);

        $this->withHeaders($this->tokenFor($inactiveStudent))
            ->getJson('/api/workout-templates/'.$private->id)
            ->assertForbidden();
    }

    public function test_assigned_student_sees_private_template_but_unassigned_student_does_not(): void
    {
        $pt = User::factory()->create(['role' => 'pt']);
        $assigned = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);

        $private = WorkoutTemplate::query()->create([
            'title' => 'Private PT plan',
            'created_by' => $pt->id,
            'visibility' => 'private',
            'is_active' => true,
        ]);
        $private->assignedUsers()->attach($assigned->id);
        PtEnrollment::query()->create([
            'student_id' => $assigned->id,
            'pt_id' => $pt->id,
            'status' => 'active',
            'started_at' => now(),
        ]);

        $this->withHeaders($this->tokenFor($assigned))
            ->getJson('/api/workout-templates/'.$private->id)
            ->assertOk();

        $this->withHeaders($this->tokenFor($other))
            ->getJson('/api/workout-templates/'.$private->id)
            ->assertForbidden();
    }
}
