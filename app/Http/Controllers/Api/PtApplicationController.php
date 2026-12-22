<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PtApplication;
use App\Http\Requests\Api\Pt\StorePtApplicationRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PtApplicationController extends Controller
{
    public function my(Request $request): JsonResponse
    {
        $application = PtApplication::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->first();

        return response()->json([
            'application' => $application,
        ]);
    }

    public function store(StorePtApplicationRequest $request): JsonResponse
    {
        $data = $request->validated();

        $user = $request->user();

        if ($user->role === 'pt') {
            throw ValidationException::withMessages([
                'application' => 'Tài khoản của bạn đã là Personal Trainer.',
            ]);
        }

        if (PtApplication::query()
            ->where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists()) {
            throw ValidationException::withMessages([
                'application' => 'Bạn đang có một đơn đăng ký PT chưa được xét duyệt.',
            ]);
        }

        $application = PtApplication::query()->create([
            'user_id' => $user->id,
            'experience' => $data['experience'],
            'goal' => $data['goal'],
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Đã gửi đơn đăng ký trở thành Personal Trainer.',
            'application' => $application,
        ], 201);
    }
}
