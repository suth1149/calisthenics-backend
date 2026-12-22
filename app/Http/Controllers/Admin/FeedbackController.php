<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exercise;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $type =$request->query('type');
        $status =$request->query('status');

        $query = Feedback::with(['user', 'answerer']);

        if ($type) {
            $query->where('type',$type);
        }

        if ($status) {
            $query->where('status',$status);
        }

        $feedbacks =$query->latest()->paginate(10)->withQueryString();

        return view('admin.feedbacks.index', compact('feedbacks', 'type', 'status'));
    }

    public function reply(Request $request, Feedback$feedback)
    {
        $request->validate([
            'reply' => 'required|string|max:1000',
        ]);

        $feedback->update([
            'reply' => $request->input('reply'),
            'status' => 'answered',
            'answered_by' => $request->user()->id,
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Đã phản hồi người dùng thành công!');
    }

    public function createExercise(Feedback $feedback)
    {
        if ($feedback->type !== 'exercise_request') {
            return back()->withErrors(['feedback' => 'Phản hồi này không phải là Yêu cầu bài tập.']);
        }

        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();

        return view('admin.feedbacks.create_exercise', compact('feedback', 'categories'));
    }

    public function storeExercise(Request $request, Feedback$feedback)
    {
        $validated =$request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'target_muscles' => 'nullable|string|max:255',
            'difficulty' => 'required|in:beginner,intermediate,advanced',
            'measurement_type' => 'required|in:reps,duration',
            'default_sets' => 'required|integer|min:1',
            'default_reps' => 'nullable|required_if:measurement_type,reps|integer|min:1',
            'default_duration_sec' => 'nullable|required_if:measurement_type,duration|integer|min:1',
            'default_rest_sec' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url',
        ]);

        $validated['created_by'] = $feedback->user_id ?? $request->user()->id;
        $validated['reviewed_by'] =$request->user()->id;
        $validated['status'] = 'approved';
        $validated['approved_at'] = now();$validated['is_active'] = true;

        Exercise::create($validated);

        $feedback->update([
            'reply' => 'Bài tập "' . $validated['name'] . '" từ đề xuất của bạn đã được Admin phê duyệt và thêm vào thư viện chính thức!',
            'status' => 'answered',
            'answered_by' => $request->user()->id,
            'replied_at' => now(),
        ]);

        return redirect()->route('admin.feedbacks.index')
            ->with('success', 'Đã tạo bài tập mới từ đề xuất và tự động hoàn thành Feedback!');
    }

    public function destroy(Feedback $feedback)
    {
        $feedback->delete();

        return redirect()->route('admin.feedbacks.index')
            ->with('success', 'Đã xóa phản hồi.');
    }
}