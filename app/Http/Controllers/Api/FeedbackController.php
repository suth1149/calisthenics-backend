<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Http\Requests\Api\Feedback\StoreFeedbackRequest;
use Illuminate\Http\JsonResponse;

class FeedbackController extends Controller
{
    public function store(StoreFeedbackRequest $request): JsonResponse
    {
        $validated = $request->validated();

        if (isset($validated['user_id']) && (int) $validated['user_id'] !== (int) $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không có quyền tạo phản hồi cho người dùng khác.',
            ], 403);
        }

        $type = in_array($validated['type'], ['general', 'other', 'suggestion'], true)
            ? 'question'
            : $validated['type'];

        $feedback = Feedback::query()->create([
            'type' => $type,
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => $request->user()->id,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Feedback created successfully.',
            'data' => $feedback,
        ], 201);
    }
}
