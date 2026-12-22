<?php

namespace Tests\Feature\Pt;

use App\Models\Category;
use App\Models\Exercise;
use App\Models\PtEnrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivateWorkoutTemplateAssignmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_view_only_lists_active_students_of_current_pt(): void
    {
        $pt = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $activeStudent = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $cancelledStudent = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $unrelatedStudent = User::factory()->create(['role' => 'user', 'is_active' => true]);

        PtEnrollment::query()->create([
            'student_id' => $activeStudent->id,
            'pt_id' => $pt->id,
            'status' => 'active',
            'started_at' => now(),
        ]);
        PtEnrollment::query()->create([
            'student_id' => $cancelledStudent->id,
            'pt_id' => $pt->id,
            'status' => 'cancelled',
            'started_at' => now(),
            'ended_at' => now(),
        ]);

        $this->actingAs($pt)
            ->get('/pt/workout-templates/create')
            ->assertOk()
            ->assertSee($activeStudent->name)
            ->assertDontSee($cancelledStudent->name)
            ->assertDontSee($unrelatedStudent->name);
    }

    public function test_private_template_requires_and_rejects_unrelated_students(): void
    {
        $pt = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $activeStudent = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $outsider = User::factory()->create(['role' => 'user', 'is_active' => true]);
        PtEnrollment::query()->create([
            'student_id' => $activeStudent->id,
            'pt_id' => $pt->id,
            'status' => 'active',
            'started_at' => now(),
        ]);

        $category = Category::query()->create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
        ]);
        $exercise = Exercise::query()->create([
            'category_id' => $category->id,
            'created_by' => $pt->id,
            'name' => 'Push Up',
            'difficulty' => 'beginner',
            'measurement_type' => 'reps',
            'default_sets' => 3,
            'default_reps' => 10,
            'status' => 'approved',
            'is_active' => true,
        ]);

        $basePayload = [
            'title' => 'Private Plan',
            'level' => 'beginner',
            'estimated_minutes' => 30,
            'visibility' => 'private',
            'exercises' => [[
                'exercise_id' => $exercise->id,
                'sets' => 3,
                'reps' => 10,
                'rest_sec' => 60,
            ]],
        ];

        $this->actingAs($pt)
            ->post('/pt/workout-templates', $basePayload)
            ->assertSessionHasErrors('assigned_users');

        $this->actingAs($pt)
            ->post('/pt/workout-templates', [
                ...$basePayload,
                'assigned_users' => [$outsider->id],
            ])
            ->assertSessionHasErrors('assigned_users.0');

        $this->actingAs($pt)
            ->post('/pt/workout-templates', [
                ...$basePayload,
                'assigned_users' => [$activeStudent->id],
            ])
            ->assertRedirect(route('pt.workout-templates.index'));
    }
}
