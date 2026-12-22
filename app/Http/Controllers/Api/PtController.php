<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Pt\EnrollPtRequest;
use App\Models\PtEnrollment;
use App\Models\User;
use App\Models\WorkoutLog;
use App\Models\WorkoutTemplate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PtController extends Controller
{
    public function index(): JsonResponse
    {
        $pts = User::query()
            ->where('role', 'pt')
            ->where('is_active', true)
            ->withCount('activePtStudents')
            ->with([
                'ptApplications' => function ($query) {
                    $query->where('status', 'approved')->latest()->limit(1);
                },
            ])
            ->orderBy('name')
            ->get()
            ->map(function (User $pt) {
                $approvedApplication = $pt->ptApplications->first();

                return [
                    'id' => $pt->id,
                    'name' => $pt->name,
                    'email' => $pt->email,
                    'bio' => $pt->bio,
                    'avatar_url' => $pt->avatar_url,
                    'experience' => $approvedApplication?->experience,
                    'goal' => $approvedApplication?->goal,
                    'active_students_count' => $pt->active_pt_students_count,
                ];
            });

        return response()->json(['pts' => $pts]);
    }

    public function my(Request $request): JsonResponse
    {
        $student = $request->user();
        $enrollment = PtEnrollment::query()
            ->with('pt')
            ->where('student_id', $student->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();

        if ($enrollment === null) {
            return response()->json(['pt' => null]);
        }

        $pt = $enrollment->pt;
        $approvedApplication = $pt->ptApplications()
            ->where('status', 'approved')
            ->latest()
            ->first();

        $assignedPrivateTemplatesCount = WorkoutTemplate::query()
            ->where('is_active', true)
            ->where('visibility', 'private')
            ->where('created_by', $pt->id)
            ->whereHas('assignedUsers', function ($query) use ($student) {
                $query->where('users.id', $student->id);
            })
            ->count();

        return response()->json([
            'pt' => [
                'id' => $pt->id,
                'name' => $pt->name,
                'email' => $pt->email,
                'bio' => $pt->bio,
                'avatar_url' => $pt->avatar_url,
                'experience' => $approvedApplication?->experience,
                'goal' => $approvedApplication?->goal,
                'started_at' => $enrollment->started_at,
                'enrollment_note' => $enrollment->note,
                'assigned_private_templates_count' => $assignedPrivateTemplatesCount,
            ],
        ]);
    }

    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || $user->role !== 'pt') {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ tài khoản PT mới có quyền truy cập thông tin này.',
            ], 403);
        }

        $activeStudentsCount = PtEnrollment::query()
            ->where('pt_id', $user->id)
            ->where('status', 'active')
            ->count();

        $privateTemplatesCount = WorkoutTemplate::query()
            ->where('created_by', $user->id)
            ->where('visibility', 'private')
            ->count();

        $totalTemplatesCount = WorkoutTemplate::query()
            ->where('created_by', $user->id)
            ->count();

        return response()->json([
            'summary' => [
                'active_students_count' => $activeStudentsCount,
                'private_templates_count' => $privateTemplatesCount,
                'total_templates_count' => $totalTemplatesCount,
            ],
        ]);
    }

    public function students(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user || $user->role !== 'pt') {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ tài khoản PT mới có quyền xem danh sách học viên.',
            ], 403);
        }

        $sevenDaysAgo = now()->subDays(7);
        $enrollments = PtEnrollment::query()
            ->with('student')
            ->where('pt_id', $user->id)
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
            $student = $enrollment->student;
            $stat = $statsByStudent->get($enrollment->student_id);
            $lastWorkoutAt = $stat?->last_workout_at ? now()->parse($stat->last_workout_at) : null;
            $needsAttention = $lastWorkoutAt === null || $lastWorkoutAt->lt($sevenDaysAgo);

            return [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'avatar_url' => $student->avatar_url,
                'enrolled_at' => $enrollment->started_at,
                'note' => $enrollment->note,
                'completed_sessions_count' => (int) ($stat?->total_sessions ?? 0),
                'recent_sessions_count' => (int) ($stat?->recent_sessions ?? 0),
                'last_workout_at' => $lastWorkoutAt?->toISOString(),
                'needs_attention' => $needsAttention,
            ];
        });

        return response()->json(['students' => $students]);
    }

    public function studentDetail(Request $request, int $studentId): JsonResponse
    {
        $user = $request->user();
        if (! $user || $user->role !== 'pt') {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ tài khoản PT mới có quyền xem thông tin học viên.',
            ], 403);
        }

        $enrollment = PtEnrollment::query()
            ->with('student')
            ->where('pt_id', $user->id)
            ->where('student_id', $studentId)
            ->where('status', 'active')
            ->first();

        if ($enrollment === null) {
            return response()->json([
                'success' => false,
                'message' => 'Học viên này không thuộc danh sách active của bạn.',
            ], 403);
        }

        $recentLogs = WorkoutLog::query()
            ->with(['exercise:id,name', 'workoutTemplate:id,title'])
            ->where('user_id', $studentId)
            ->orderByDesc('logged_at')
            ->limit(15)
            ->get()
            ->map(fn (WorkoutLog $log) => [
                'id' => $log->id,
                'exercise_name' => $log->exercise?->name,
                'template_title' => $log->workoutTemplate?->title,
                'total_reps' => $log->total_reps,
                'total_duration_sec' => $log->total_duration_sec,
                'max_weight' => $log->max_weight,
                'logged_at' => $log->logged_at?->toISOString(),
            ]);

        $sevenDaysAgo = now()->subDays(7);
        $lastWorkoutAt = $recentLogs->first()['logged_at'] ?? null;

        return response()->json([
            'student' => [
                'id' => $enrollment->student->id,
                'name' => $enrollment->student->name,
                'email' => $enrollment->student->email,
                'avatar_url' => $enrollment->student->avatar_url,
                'enrolled_at' => $enrollment->started_at,
                'note' => $enrollment->note,
                'last_workout_at' => $lastWorkoutAt,
                'needs_attention' => $lastWorkoutAt === null || now()->parse($lastWorkoutAt)->lt($sevenDaysAgo),
            ],
            'recent_logs' => $recentLogs,
        ]);
    }

    public function enroll(EnrollPtRequest $request, int $ptId): JsonResponse
    {
        $student = $request->user();
        $pt = User::query()->find($ptId);

        if ($pt === null) {
            throw ValidationException::withMessages([
                'pt_id' => 'Không tìm thấy PT được chọn.',
            ]);
        }

        if ($pt->role !== 'pt' || ! $pt->is_active) {
            throw ValidationException::withMessages([
                'pt_id' => 'Tài khoản được chọn không phải PT đang hoạt động.',
            ]);
        }

        if ($ptId === $student->id) {
            throw ValidationException::withMessages([
                'pt_id' => 'Bạn không thể tự đăng ký theo chính mình.',
            ]);
        }

        $data = $request->validated();

        $enrollment = DB::transaction(function () use ($student, $ptId, $data) {
            $current = PtEnrollment::query()
                ->where('student_id', $student->id)
                ->where('status', 'active')
                ->latest('started_at')
                ->lockForUpdate()
                ->first();

            if ($current !== null && $current->pt_id === $ptId) {
                throw ValidationException::withMessages([
                    'pt_id' => 'Bạn đang đăng ký theo PT này.',
                ]);
            }

            if ($current !== null) {
                $current->update([
                    'status' => 'cancelled',
                    'ended_at' => now(),
                ]);
            }

            return PtEnrollment::query()->create([
                'student_id' => $student->id,
                'pt_id' => $ptId,
                'status' => 'active',
                'note' => $data['note'] ?? null,
                'started_at' => now(),
            ]);
        });

        return response()->json([
            'message' => 'Đăng ký PT thành công.',
            'enrollment' => $enrollment,
        ], 201);
    }

    public function cancel(Request $request): JsonResponse
    {
        $enrollment = PtEnrollment::query()
            ->where('student_id', $request->user()->id)
            ->where('status', 'active')
            ->latest('started_at')
            ->first();

        if ($enrollment === null) {
            throw ValidationException::withMessages([
                'pt' => 'Bạn hiện chưa đăng ký theo PT nào.',
            ]);
        }

        $enrollment->update([
            'status' => 'cancelled',
            'ended_at' => now(),
        ]);

        return response()->json([
            'message' => 'Đã hủy đăng ký PT.',
            'pt' => null,
        ]);
    }
}
