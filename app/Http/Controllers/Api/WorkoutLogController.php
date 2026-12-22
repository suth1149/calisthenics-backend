<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorkoutLog;
use App\Http\Requests\Api\Workout\StoreWorkoutLogRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WorkoutLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $logs = WorkoutLog::query()
            ->with(['exercise:id,name', 'workoutTemplate:id,title'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('logged_at')
            ->get();

        return response()->json(['data' => $logs]);
    }

    public function store(StoreWorkoutLogRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if ((int) $validated['user_id'] !== (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền tạo nhật ký cho người dùng khác.',
            ], 403);
        }

        $validated['total_reps'] = $validated['total_reps'] ?? 0;
        $validated['total_duration_sec'] = $validated['total_duration_sec'] ?? 0;
        $validated['max_weight'] = $validated['max_weight'] ?? 0;
        $validated['logged_at'] = $validated['logged_at'] ?? now();

        $workoutLog = WorkoutLog::query()->create($validated);

        return response()->json([
            'message' => 'Workout log created successfully.',
            'data' => $workoutLog,
        ], 201);
    }
}
