<?php

namespace App\Http\Controllers\Pt;

use App\Http\Controllers\Controller;
use App\Models\PtEnrollment;
use App\Models\WorkoutLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $pt = $request->user();
        $sevenDaysAgo = now()->subDays(7);

        $enrollments = PtEnrollment::query()
            ->with('student')
            ->where('pt_id', $pt->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->get();

        $studentIds = $enrollments->pluck('student_id')->all();

        $statsByStudent = empty($studentIds)
            ? collect()
            : WorkoutLog::query()
                ->selectRaw('user_id, COUNT(*) as total_sessions, SUM(CASE WHEN logged_at >= ? THEN 1 ELSE 0 END) as recent_sessions, MAX(logged_at) as last_workout_at', [$sevenDaysAgo])
                ->whereIn('user_id', $studentIds)
                ->groupBy('user_id')
                ->get()
                ->keyBy('user_id');

        $students = $enrollments->map(function (PtEnrollment $enrollment) use ($statsByStudent, $sevenDaysAgo) {
            $stat = $statsByStudent->get($enrollment->student_id);
            $lastWorkoutAt = $stat?->last_workout_at ? now()->parse($stat->last_workout_at) : null;

            return [
                'student' => $enrollment->student,
                'enrolled_at' => $enrollment->started_at,
                'note' => $enrollment->note,
                'total_sessions' => (int) ($stat?->total_sessions ?? 0),
                'recent_sessions' => (int) ($stat?->recent_sessions ?? 0),
                'last_workout_at' => $lastWorkoutAt,
                'needs_attention' => $lastWorkoutAt === null || $lastWorkoutAt->lt($sevenDaysAgo),
            ];
        });

        return view('pt.students.index', compact('students'));
    }

    public function show(Request $request, int $studentId): View
    {
        $pt = $request->user();
        $enrollment = PtEnrollment::query()
            ->with('student')
            ->where('pt_id', $pt->id)
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->firstOrFail();

        $recentLogs = WorkoutLog::query()
            ->with(['exercise:id,name', 'workoutTemplate:id,title'])
            ->where('user_id', $studentId)
            ->orderByDesc('logged_at')
            ->limit(20)
            ->get();

        $lastWorkoutAt = $recentLogs->first()?->logged_at;
        $needsAttention = $lastWorkoutAt === null || $lastWorkoutAt->lt(now()->subDays(7));

        return view('pt.students.show', [
            'student' => $enrollment->student,
            'enrollment' => $enrollment,
            'recentLogs' => $recentLogs,
            'lastWorkoutAt' => $lastWorkoutAt,
            'needsAttention' => $needsAttention,
        ]);
    }
}
