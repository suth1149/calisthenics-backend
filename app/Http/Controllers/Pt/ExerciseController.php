<?php

namespace App\Http\Controllers\Pt;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    public function index(Request $request)
    {
        $exercises = Exercise::with('category')
            ->where('created_by', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('pt.exercises.index', compact('exercises'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return view('pt.exercises.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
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

        $validated['created_by'] = $request->user()->id;
        $validated['status'] = 'pending';
        $validated['is_active'] = true;

        Exercise::create($validated);

        return redirect()->route('pt.exercises.index')->with('success', 'Đã gửi bài tập! Đang chờ Admin kiểm duyệt.');
    }
}