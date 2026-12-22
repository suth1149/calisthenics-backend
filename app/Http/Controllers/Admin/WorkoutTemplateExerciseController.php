<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\WorkoutTemplate;
use App\Models\WorkoutTemplateExercise;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkoutTemplateExerciseController extends Controller
{
    private function validationRules(): array
    {
        return [
            'exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'sets' => ['required', 'integer', 'min:1', 'max:20'],
            'reps' => ['nullable', 'integer', 'min:1', 'max:500'],
            'duration_sec' => ['nullable', 'integer', 'min:1', 'max:3600'],
            'rest_sec' => ['required', 'integer', 'min:0', 'max:600'],
            'notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'exercise_id.required' => 'Vui lòng chọn bài tập.',
            'exercise_id.integer' => 'Bài tập không hợp lệ.',
            'exercise_id.exists' => 'Bài tập được chọn không tồn tại trên hệ thống.',

            'sets.required' => 'Vui lòng nhập số sets.',
            'sets.integer' => 'Số sets phải là số nguyên.',
            'sets.min' => 'Số sets phải ít nhất là 1.',
            'sets.max' => 'Số sets không được vượt quá 20.',

            'reps.integer' => 'Số reps phải là số nguyên.',
            'reps.min' => 'Số reps phải ít nhất là 1.',
            'reps.max' => 'Số reps không được vượt quá 500.',

            'duration_sec.integer' => 'Thời gian giữ phải là số nguyên (giây).',
            'duration_sec.min' => 'Thời gian giữ phải ít nhất là 1 giây.',
            'duration_sec.max' => 'Thời gian giữ không được vượt quá 3600 giây.',

            'rest_sec.required' => 'Vui lòng nhập thời gian nghỉ giữa hiệp.',
            'rest_sec.integer' => 'Thời gian nghỉ phải là số nguyên (giây).',
            'rest_sec.min' => 'Thời gian nghỉ không được nhỏ hơn 0 giây.',
            'rest_sec.max' => 'Thời gian nghỉ không được vượt quá 600 giây.',

            'notes.max' => 'Ghi chú không được vượt quá 255 ký tự.',
        ];
    }

    public function index(Request $request)
{
    $templateId = $request->query('workout_template_id');
    $exerciseId = $request->query('exercise_id');

    $templates = WorkoutTemplate::orderBy('title')->get();
    $exercises = Exercise::orderBy('name')->get();

    $query = WorkoutTemplateExercise::with(['template', 'exercise.category'])
        ->orderBy('workout_template_id')
        ->orderBy('sort_order');

    if ($templateId) {
        $query->where('workout_template_id', $templateId);
    }

    if ($exerciseId) {
        $query->where('exercise_id', $exerciseId);
    }

    $templateExercises = $query->paginate(15)->withQueryString();

    return view('admin.workout_template_exercises.index', compact(
        'templateExercises',
        'templates',
        'exercises',
        'templateId',
        'exerciseId'
    ));
}

    public function create(WorkoutTemplate $workoutTemplate)
    {
        $exercises = Exercise::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.workout_template_exercises.create', compact('workoutTemplate', 'exercises'));
    }

    public function store(Request $request, WorkoutTemplate $workoutTemplate)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $exercise = Exercise::find($validated['exercise_id']);
        $isDuration = $exercise?->measurement_type === 'duration';

        $nextOrder = ((int) WorkoutTemplateExercise::where('workout_template_id', $workoutTemplate->id)->max('sort_order')) + 1;

        WorkoutTemplateExercise::create([
            'workout_template_id' => $workoutTemplate->id,
            'exercise_id' => $validated['exercise_id'],
            'sort_order' => $nextOrder,
            'sets' => $validated['sets'],
            'reps' => $isDuration ? null : ($validated['reps'] ?? ($exercise?->default_reps ?? 10)),
            'duration_sec' => $isDuration ? ($validated['duration_sec'] ?? ($exercise?->default_duration_sec ?? 30)) : null,
            'rest_sec' => $validated['rest_sec'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.workout-templates.show', $workoutTemplate)
            ->with('success', 'Đã thêm bài tập vào giáo án.');
    }

    public function edit(WorkoutTemplateExercise $templateExercise)
    {
        $templateExercise->load(['template', 'exercise.category']);

        $exercises = Exercise::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.workout_template_exercises.edit', compact('templateExercise', 'exercises'));
    }

    public function update(Request $request, WorkoutTemplateExercise $templateExercise)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $exercise = Exercise::find($validated['exercise_id']);
        $isDuration = $exercise?->measurement_type === 'duration';

        $templateExercise->update([
            'exercise_id' => $validated['exercise_id'],
            'sets' => $validated['sets'],
            'reps' => $isDuration ? null : ($validated['reps'] ?? $templateExercise->reps),
            'duration_sec' => $isDuration ? ($validated['duration_sec'] ?? $templateExercise->duration_sec) : null,
            'rest_sec' => $validated['rest_sec'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()
            ->route('admin.workout-templates.show', $templateExercise->workout_template_id)
            ->with('success', 'Đã cập nhật thông số bài tập trong giáo án.');
    }

    public function move(Request $request, WorkoutTemplateExercise $templateExercise)
    {
        $validated = $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ], [
            'direction.required' => 'Thiếu hướng di chuyển.',
            'direction.in' => 'Hướng di chuyển không hợp lệ.',
        ]);

        $items = WorkoutTemplateExercise::where('workout_template_id', $templateExercise->workout_template_id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->values();

        $currentIndex = $items->search(fn ($item) => $item->id === $templateExercise->id);
        if ($currentIndex === false) {
            return back();
        }

        $targetIndex = $validated['direction'] === 'up' ? $currentIndex - 1 : $currentIndex + 1;
        if ($targetIndex < 0 || $targetIndex >= $items->count()) {
            return back();
        }

        $swapItem = $items[$targetIndex];
        $tempOrder = $templateExercise->sort_order;
        $templateExercise->update(['sort_order' => $swapItem->sort_order]);
        $swapItem->update(['sort_order' => $tempOrder]);

        $this->reindex($templateExercise->workout_template_id);

        return back()->with('success', 'Đã cập nhật thứ tự bài tập.');
    }

    public function destroy(WorkoutTemplateExercise $templateExercise)
    {
        $templateId = $templateExercise->workout_template_id;
        $templateExercise->delete();
        $this->reindex($templateId);

        return back()->with('success', 'Đã xóa bài tập khỏi giáo án.');
    }

    private function reindex(int $templateId): void
    {
        $items = WorkoutTemplateExercise::where('workout_template_id', $templateId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        foreach ($items as $idx => $item) {
            $item->update(['sort_order' => $idx + 1]);
        }
    }
}