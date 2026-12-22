<?php

namespace App\Http\Controllers\Pt;

use App\Http\Controllers\Controller;
use App\Models\PtEnrollment;
use App\Models\User;
use App\Models\WorkoutTemplate;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $pt = $request->user();
        $overview = $this->buildOverview($pt, 30);

        $recentTemplates = WorkoutTemplate::query()
            ->where('created_by', $pt->id)
            ->withCount('templateExercises')
            ->latest()
            ->limit(5)
            ->get();

        return view('pt.dashboard', [
            'stats' => $overview['stats'],
            'recentStudents' => $overview['students']->take(5),
            'attentionStudents' => $overview['students']
                ->filter(fn (array $student) => $student['needs_attention'])
                ->sortBy(fn (array $student) => $student['last_workout_at']?->timestamp ?? 0)
                ->take(5)
                ->values(),
            'recentTemplates' => $recentTemplates,
        ]);
    }

    public function statistics(Request $request): View
    {
        $validated = $request->validate([
            'period' => ['nullable', 'in:7,30,90'],
        ]);
        $periodDays = (int) ($validated['period'] ?? 30);
        $overview = $this->buildOverview($request->user(), $periodDays);

        return view('pt.statistics', [
            'stats' => $overview['stats'],
            'periodDays' => $periodDays,
            'periodStart' => $overview['periodStart'],
            'chartData' => $overview['chartData'],
            'chartTotal' => $overview['stats']['log_entries_in_period'],
        ]);
    }

    /**
     * @return array{
     *     stats: array<string, int|float>,
     *     students: Collection<int, array<string, mixed>>,
     *     periodStart: Carbon,
     *     chartData: array<int, array{label: string, count: int}>
     * }
     */
    private function buildOverview(User $pt, int $periodDays): array
    {
        $now = now();
        $periodStart = $now->copy()->startOfDay()->subDays($periodDays - 1);

        $enrollments = PtEnrollment::query()
            ->with('student:id,name,email,avatar_url')
            ->where('pt_id', $pt->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->get()
            ->unique('student_id')
            ->values();

        $studentActivity = $this->eligibleWorkoutLogs($pt->id)
            ->selectRaw('logs.user_id, COUNT(*) as total_logs, MAX(logs.logged_at) as last_workout_at')
            ->groupBy('logs.user_id')
            ->get()
            ->keyBy('user_id');

        $students = $enrollments->map(function (PtEnrollment $enrollment) use ($studentActivity, $now) {
            $activity = $studentActivity->get($enrollment->student_id);
            $lastWorkoutAt = $activity?->last_workout_at
                ? Carbon::parse($activity->last_workout_at)
                : null;

            return [
                'student' => $enrollment->student,
                'enrolled_at' => $enrollment->started_at,
                'total_logs' => (int) ($activity?->total_logs ?? 0),
                'last_workout_at' => $lastWorkoutAt,
                'needs_attention' => $lastWorkoutAt === null || $lastWorkoutAt->lt($now->copy()->subDays(7)),
            ];
        });

        $newStudentsCount = PtEnrollment::query()
            ->where('pt_id', $pt->id)
            ->where('status', 'active')
            ->whereBetween('started_at', [$periodStart, $now])
            ->distinct()
            ->count('student_id');

        $inactiveStudentsCount = DB::table('pt_enrollments as ended')
            ->where('ended.pt_id', $pt->id)
            ->where('ended.status', 'cancelled')
            ->whereNotExists(function (QueryBuilder $query) use ($pt) {
                $query->selectRaw('1')
                    ->from('pt_enrollments as current')
                    ->whereColumn('current.student_id', 'ended.student_id')
                    ->where('current.pt_id', $pt->id)
                    ->where('current.status', 'active');
            })
            ->distinct()
            ->count('ended.student_id');

        $templateStats = DB::table('workout_templates')
            ->where('created_by', $pt->id)
            ->selectRaw(
                "COUNT(*) as total, SUM(CASE WHEN visibility = 'public' THEN 1 ELSE 0 END) as public_count, SUM(CASE WHEN visibility = 'private' THEN 1 ELSE 0 END) as private_count, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count"
            )
            ->first();

        $currentAssignmentsCount = DB::table('workout_template_user as assignments')
            ->join('workout_templates as templates', 'templates.id', '=', 'assignments.workout_template_id')
            ->where('templates.created_by', $pt->id)
            ->count();

        $assignedActiveStudentsCount = DB::table('workout_template_user as assignments')
            ->join('workout_templates as templates', 'templates.id', '=', 'assignments.workout_template_id')
            ->where('templates.created_by', $pt->id)
            ->where('templates.is_active', true)
            ->whereExists(function (QueryBuilder $query) use ($pt) {
                $query->selectRaw('1')
                    ->from('pt_enrollments as current')
                    ->whereColumn('current.student_id', 'assignments.user_id')
                    ->where('current.pt_id', $pt->id)
                    ->where('current.status', 'active');
            })
            ->distinct()
            ->count('assignments.user_id');

        $periodLogs = $this->eligibleWorkoutLogs($pt->id)
            ->whereBetween('logs.logged_at', [$periodStart, $now]);
        $periodLogCount = (clone $periodLogs)->count();
        $studentsWithPeriodLogsCount = (clone $periodLogs)
            ->distinct()
            ->count('logs.user_id');
        $dailyLogCounts = (clone $periodLogs)
            ->selectRaw('DATE(logs.logged_at) as log_date, COUNT(*) as total')
            ->groupBy('log_date')
            ->orderBy('log_date')
            ->get()
            ->keyBy('log_date');

        $stats = [
            'active_students' => $enrollments->count(),
            'new_students_in_period' => $newStudentsCount,
            'inactive_students' => $inactiveStudentsCount,
            'students_without_logs' => $students->where('total_logs', 0)->count(),
            'students_over_seven_days' => $students->where('needs_attention', true)->count(),
            'students_without_logs_in_period' => max(0, $enrollments->count() - $studentsWithPeriodLogsCount),
            'log_entries_in_period' => $periodLogCount,
            'average_log_entries_per_active_student' => $enrollments->isEmpty()
                ? 0
                : round($periodLogCount / $enrollments->count(), 1),
            'total_templates' => (int) ($templateStats->total ?? 0),
            'public_templates' => (int) ($templateStats->public_count ?? 0),
            'private_templates' => (int) ($templateStats->private_count ?? 0),
            'active_templates' => (int) ($templateStats->active_count ?? 0),
            'current_assignments' => $currentAssignmentsCount,
            'assigned_active_students' => $assignedActiveStudentsCount,
        ];

        return [
            'stats' => $stats,
            'students' => $students,
            'periodStart' => $periodStart,
            'chartData' => $this->buildChartData($dailyLogCounts, $periodStart, $now, $periodDays),
        ];
    }

    private function eligibleWorkoutLogs(int $ptId): QueryBuilder
    {
        return DB::table('workout_logs as logs')
            ->whereExists(function (QueryBuilder $query) use ($ptId) {
                $query->selectRaw('1')
                    ->from('pt_enrollments as enrollment')
                    ->whereColumn('enrollment.student_id', 'logs.user_id')
                    ->where('enrollment.pt_id', $ptId)
                    ->where('enrollment.status', 'active')
                    ->whereNotNull('enrollment.started_at')
                    ->whereColumn('logs.logged_at', '>=', 'enrollment.started_at');
            });
    }

    /**
     * @param  Collection<int, object>  $dailyLogCounts
     * @return array<int, array{label: string, count: int}>
     */
    private function buildChartData($dailyLogCounts, Carbon $periodStart, Carbon $now, int $periodDays): array
    {
        $weekly = $periodDays === 90;
        $counts = [];

        foreach ($dailyLogCounts as $date => $row) {
            $day = Carbon::parse($date);
            $bucket = $weekly
                ? $day->copy()->startOfWeek(Carbon::MONDAY)->toDateString()
                : $day->toDateString();
            $counts[$bucket] = ($counts[$bucket] ?? 0) + (int) $row->total;
        }

        $firstBucket = $weekly
            ? $periodStart->copy()->startOfWeek(Carbon::MONDAY)
            : $periodStart->copy()->startOfDay();
        $lastBucket = $weekly
            ? $now->copy()->startOfWeek(Carbon::MONDAY)
            : $now->copy()->startOfDay();
        $step = $weekly ? '1 week' : '1 day';
        $chartData = [];

        for ($cursor = $firstBucket; $cursor->lte($lastBucket); $cursor->add($step)) {
            $key = $cursor->toDateString();
            $chartData[] = [
                'label' => $cursor->format('d/m'),
                'count' => $counts[$key] ?? 0,
            ];
        }

        return $chartData;
    }
}
