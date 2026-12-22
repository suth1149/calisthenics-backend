<?php

namespace Tests\Feature\Pt;

use App\Models\Category;
use App\Models\Exercise;
use App\Models\PtEnrollment;
use App\Models\User;
use App\Models\WorkoutLog;
use App\Models\WorkoutTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_pt_dashboard_and_statistics_are_not_available_to_non_pt_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('href="'.route('admin.users.index').'"', false)
            ->assertDontSee('href="'.route('pt.statistics').'"', false);

        $this->actingAs($admin)
            ->get(route('pt.dashboard'))
            ->assertRedirect(route('dashboard'));

        $this->actingAs($admin)
            ->get(route('pt.statistics'))
            ->assertRedirect(route('dashboard'));

        $pt = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $this->actingAs($pt)
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_shared_sidebar_preserves_role_specific_navigation(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $pt = User::factory()->create(['role' => 'pt', 'is_active' => true]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('href="'.route('admin.pt-applications.index').'"', false)
            ->assertDontSee('href="'.route('pt.statistics').'"', false);

        $this->actingAs($pt)
            ->get(route('pt.dashboard'))
            ->assertOk()
            ->assertSee('href="'.route('pt.students.index').'"', false)
            ->assertSee('href="'.route('pt.statistics').'"', false)
            ->assertDontSee('href="'.route('admin.pt-applications.index').'"', false)
            ->assertDontSee('href="'.route('admin.users.index').'"', false);
    }

    public function test_statistics_filter_logs_and_scope_them_to_current_pt_enrollment(): void
    {
        $pt = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $otherPt = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $student = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $otherStudent = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $exercise = $this->createExercise($pt);

        PtEnrollment::query()->create([
            'student_id' => $student->id,
            'pt_id' => $pt->id,
            'status' => 'active',
            'started_at' => now()->subDays(20),
        ]);
        PtEnrollment::query()->create([
            'student_id' => $otherStudent->id,
            'pt_id' => $otherPt->id,
            'status' => 'active',
            'started_at' => now()->subDays(20),
        ]);
        $formerStudent = User::factory()->create(['role' => 'user', 'is_active' => true]);
        PtEnrollment::query()->create([
            'student_id' => $formerStudent->id,
            'pt_id' => $pt->id,
            'status' => 'cancelled',
            'started_at' => now()->subDays(60),
            'ended_at' => now()->subDays(30),
        ]);

        $this->createWorkoutLog($student, $exercise, now()->subDays(25));
        $this->createWorkoutLog($student, $exercise, now()->subDays(10));
        $this->createWorkoutLog($student, $exercise, now()->subDays(2));
        $this->createWorkoutLog($otherStudent, $exercise, now()->subDay());

        $template = WorkoutTemplate::query()->create([
            'created_by' => $pt->id,
            'title' => 'PT plan',
            'visibility' => 'private',
            'is_active' => true,
        ]);
        $template->assignedUsers()->attach($student->id);
        $otherTemplate = WorkoutTemplate::query()->create([
            'created_by' => $otherPt->id,
            'title' => 'Other PT plan',
            'visibility' => 'public',
            'is_active' => true,
        ]);
        $otherTemplate->assignedUsers()->attach($student->id);

        $sevenDayResponse = $this->actingAs($pt)
            ->get(route('pt.statistics', ['period' => 7]))
            ->assertOk()
            ->assertSee('data-testid="stat-log-entries"', false)
            ->assertSee('data-testid="stat-active-students"', false)
            ->assertDontSee('Other PT plan');

        $this->assertStatValue($sevenDayResponse->getContent(), 'stat-log-entries', '1');
        $this->assertStatValue($sevenDayResponse->getContent(), 'stat-active-students', '1');
        $this->assertStatValue($sevenDayResponse->getContent(), 'stat-new-students', '0');
        $this->assertStatValue($sevenDayResponse->getContent(), 'stat-inactive-students', '1');
        $this->assertStatValue($sevenDayResponse->getContent(), 'stat-current-assignments', '1');
        $this->assertStatValue($sevenDayResponse->getContent(), 'stat-assigned-active-students', '1');

        $thirtyDayResponse = $this->get(route('pt.statistics', ['period' => 30]))
            ->assertOk();

        $this->assertStatValue($thirtyDayResponse->getContent(), 'stat-log-entries', '2');
        $this->assertStatValue($thirtyDayResponse->getContent(), 'stat-new-students', '1');

        $ninetyDayResponse = $this->get(route('pt.statistics', ['period' => 90]))
            ->assertOk()
            ->assertSee('Tổng log theo tuần');
        $this->assertStatValue($ninetyDayResponse->getContent(), 'stat-log-entries', '2');
    }

    public function test_dashboard_and_statistics_render_real_empty_states_for_pt_with_no_data(): void
    {
        $pt = User::factory()->create(['role' => 'pt', 'is_active' => true]);

        $dashboard = $this->actingAs($pt)
            ->get(route('pt.dashboard'))
            ->assertOk()
            ->assertSee('dashboard-active-students')
            ->assertSee('Bạn chưa có học viên active.');

        $this->assertStatValue($dashboard->getContent(), 'dashboard-active-students', '0');
        $this->assertStatValue($dashboard->getContent(), 'dashboard-total-templates', '0');

        $statistics = $this->get(route('pt.statistics'))
            ->assertOk()
            ->assertSee('activity-chart-empty');

        $this->assertStatValue($statistics->getContent(), 'stat-log-entries', '0');
        $this->assertStatValue($statistics->getContent(), 'stat-total-templates', '0');
    }

    public function test_logs_are_not_attributed_when_current_enrollment_start_date_is_missing(): void
    {
        $pt = User::factory()->create(['role' => 'pt', 'is_active' => true]);
        $student = User::factory()->create(['role' => 'user', 'is_active' => true]);
        $exercise = $this->createExercise($pt);

        PtEnrollment::query()->create([
            'student_id' => $student->id,
            'pt_id' => $pt->id,
            'status' => 'active',
            'started_at' => null,
        ]);
        $this->createWorkoutLog($student, $exercise, now()->subDay());

        $response = $this->actingAs($pt)
            ->get(route('pt.statistics', ['period' => 7]))
            ->assertOk()
            ->assertSee('Không bao gồm log không xác định được ngày bắt đầu enrollment');

        $this->assertStatValue($response->getContent(), 'stat-log-entries', '0');
        $this->assertStatValue($response->getContent(), 'stat-students-without-logs', '1');
    }

    private function createExercise(User $creator): Exercise
    {
        $category = Category::query()->create([
            'name' => 'Test Category',
            'slug' => 'test-category',
            'is_active' => true,
        ]);

        return Exercise::query()->create([
            'category_id' => $category->id,
            'created_by' => $creator->id,
            'name' => 'Push Up',
            'difficulty' => 'beginner',
            'measurement_type' => 'reps',
            'default_sets' => 3,
            'default_reps' => 10,
            'status' => 'approved',
            'is_active' => true,
        ]);
    }

    private function createWorkoutLog(User $student, Exercise $exercise, $loggedAt): void
    {
        WorkoutLog::query()->create([
            'user_id' => $student->id,
            'exercise_id' => $exercise->id,
            'sets_data' => [['exercise_id' => $exercise->id, 'sets' => [['set_number' => 1, 'reps' => 10]]]],
            'total_reps' => 10,
            'total_duration_sec' => 0,
            'max_weight' => 0,
            'logged_at' => $loggedAt,
        ]);
    }

    private function assertStatValue(string $html, string $testId, string $expected): void
    {
        $pattern = '/data-testid="'.preg_quote($testId, '/').'"[^>]*>([^<]*)</';
        $this->assertSame(1, preg_match($pattern, $html, $matches), "Could not find stat {$testId}.");
        $this->assertSame($expected, trim($matches[1]), "Unexpected value for stat {$testId}.");
    }
}
