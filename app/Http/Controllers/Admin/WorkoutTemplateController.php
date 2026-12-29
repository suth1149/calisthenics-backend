<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exercise;
use App\Models\WorkoutTemplate;
use App\Models\WorkoutTemplateExercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WorkoutTemplateController extends Controller
{
    private function validationRules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'estimated_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'is_active' => ['nullable', 'boolean'],
            'exercises' => ['required', 'array', 'min:1'],
            'exercises.*.exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'exercises.*.sets' => ['required', 'integer', 'min:1', 'max:20'],
            'exercises.*.reps' => ['nullable', 'integer', 'min:1', 'max:500'],
            'exercises.*.duration_sec' => ['nullable', 'integer', 'min:1', 'max:3600'],
            'exercises.*.rest_sec' => ['required', 'integer', 'min:0', 'max:600'],
            'exercises.*.notes' => ['nullable', 'string', 'max:255'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tên giáo án mẫu.',
            'title.max' => 'Tên giáo án không được vượt quá 255 ký tự.',
            'level.required' => 'Vui lòng chọn cấp độ phù hợp.',
            'level.in' => 'Cấp độ chỉ bao gồm: beginner, intermediate hoặc advanced.',
            'estimated_minutes.required' => 'Vui lòng nhập thời lượng ước tính.',
            'estimated_minutes.integer' => 'Thời lượng phải là số nguyên (phút).',
            'estimated_minutes.min' => 'Thời lượng phải ít nhất 1 phút.',
            'estimated_minutes.max' => 'Thời lượng không vượt quá 300 phút.',
            'exercises.required' => 'Giáo án phải có ít nhất 1 bài tập.',
            'exercises.min' => 'Vui lòng thêm ít nhất 1 bài tập vào giáo án.',
            'exercises.*.exercise_id.required' => 'Vui lòng chọn bài tập.',
            'exercises.*.exercise_id.exists' => 'Bài tập được chọn không tồn tại.',
            'exercises.*.sets.required' => 'Số sets không được bỏ trống.',
            'exercises.*.sets.min' => 'Số sets ít nhất là 1.',
            'exercises.*.rest_sec.required' => 'Thời gian nghỉ không được bỏ trống.',
        ];
    }

    public function index(Request $request)
    {
        $search = $request->query('search');
        $level = $request->query('level');

        $query = WorkoutTemplate::withCount('templateExercises');

        if ($search) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        if ($level) {
            $query->where('level', $level);
        }

        $templates = $query->latest()->paginate(10)->withQueryString();

        return view('admin.workout_templates.index', compact('templates', 'search', 'level'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $exercises = Exercise::where('is_active', true)->orderBy('name')->get();

        return view('admin.workout_templates.create', compact('categories', 'exercises'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        DB::transaction(function () use ($request, $validated) {
            $template = WorkoutTemplate::create([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'level' => $validated['level'],
                'estimated_minutes' => $validated['estimated_minutes'],
                'is_active' => $request->boolean('is_active', true),
                'created_by' => $request->user()?->id,
            ]);

            foreach ($validated['exercises'] as $index => $item) {
                WorkoutTemplateExercise::create([
                    'workout_template_id' => $template->id,
                    'exercise_id' => $item['exercise_id'],
                    'order_index' => $index + 1,
                    'sets' => $item['sets'],
                    'reps' => $item['reps'] ?? null,
                    'duration_sec' => $item['duration_sec'] ?? null,
                    'rest_sec' => $item['rest_sec'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }
        });

        return redirect()
            ->route('admin.workout-templates.index')
            ->with('success', 'Đã tạo giáo án mẫu mới thành công!');
    }

    public function show(WorkoutTemplate $workoutTemplate)
    {
        $workoutTemplate->load([
            'templateExercises' => fn ($q) => $q->orderBy('order_index')->with('exercise.category'),
        ]);

        $availableExercises = Exercise::with('category')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.workout_templates.show', compact('workoutTemplate', 'availableExercises'));
    }

    public function destroy(WorkoutTemplate $workoutTemplate)
    {
        $title = $workoutTemplate->title;
        $workoutTemplate->delete();

        return redirect()
            ->route('admin.workout-templates.index')
            ->with('success', "Đã xóa giáo án \"{$title}\".");
    }

    public function toggleActive(WorkoutTemplate $workoutTemplate)
    {
        $workoutTemplate->update([
            'is_active' => ! $workoutTemplate->is_active,
        ]);

        $stateText = $workoutTemplate->is_active ? 'Active' : 'Inactive';

        return back()->with('success', "Đã chuyển giáo án sang trạng thái {$stateText}.");
    }

    public function addExercise(Request $request, WorkoutTemplate $workoutTemplate)
    {
        $validated = $request->validate([
            'exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'sets' => ['required', 'integer', 'min:1', 'max:20'],
            'reps' => ['nullable', 'integer', 'min:1', 'max:500'],
            'duration_sec' => ['nullable', 'integer', 'min:1', 'max:3600'],
            'rest_sec' => ['required', 'integer', 'min:0', 'max:600'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'exercise_id.required' => 'Vui lòng chọn bài tập cần thêm.',
            'exercise_id.exists' => 'Bài tập được chọn không tồn tại.',
            'sets.required' => 'Vui lòng nhập số sets.',
            'sets.min' => 'Số sets phải ít nhất là 1.',
            'sets.max' => 'Số sets không vượt quá 20.',
            'reps.min' => 'Số reps phải ít nhất là 1.',
            'reps.max' => 'Số reps không vượt quá 500.',
            'duration_sec.min' => 'Thời gian giữ phải ít nhất là 1 giây.',
            'duration_sec.max' => 'Thời gian giữ không vượt quá 3600 giây.',
            'rest_sec.required' => 'Vui lòng nhập thời gian nghỉ.',
            'rest_sec.min' => 'Thời gian nghỉ không nhỏ hơn 0 giây.',
            'rest_sec.max' => 'Thời gian nghỉ không vượt quá 600 giây.',
            'notes.max' => 'Ghi chú không vượt quá 255 ký tự.',
        ]);

        $nextOrder = ($workoutTemplate->templateExercises()->max('order_index') ?? 0) + 1;

        WorkoutTemplateExercise::create([
            'workout_template_id' => $workoutTemplate->id,
            'exercise_id' => $validated['exercise_id'],
            'order_index' => $nextOrder,
            'sets' => $validated['sets'],
            'reps' => $validated['reps'] ?? null,
            'duration_sec' => $validated['duration_sec'] ?? null,
            'rest_sec' => $validated['rest_sec'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Đã thêm bài tập vào giáo án.');
    }

    public function updateExercise(Request $request, WorkoutTemplateExercise $templateExercise)
    {
        $validated = $request->validate([
            'sets' => ['required', 'integer', 'min:1', 'max:20'],
            'reps' => ['nullable', 'integer', 'min:1', 'max:500'],
            'duration_sec' => ['nullable', 'integer', 'min:1', 'max:3600'],
            'rest_sec' => ['required', 'integer', 'min:0', 'max:600'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], [
            'sets.required' => 'Số sets không được bỏ trống.',
            'sets.min' => 'Số sets ít nhất là 1.',
            'sets.max' => 'Số sets tối đa là 20.',
            'reps.min' => 'Số reps ít nhất là 1.',
            'reps.max' => 'Số reps tối đa là 500.',
            'duration_sec.min' => 'Thời gian giữ ít nhất là 1 giây.',
            'duration_sec.max' => 'Thời gian giữ tối đa là 3600 giây.',
            'rest_sec.required' => 'Thời gian nghỉ không được bỏ trống.',
            'rest_sec.min' => 'Thời gian nghỉ không nhỏ hơn 0 giây.',
            'rest_sec.max' => 'Thời gian nghỉ tối đa là 600 giây.',
            'notes.max' => 'Ghi chú tối đa 255 ký tự.',
        ]);

        $templateExercise->update([
            'sets' => $validated['sets'],
            'reps' => $validated['reps'] ?? null,
            'duration_sec' => $validated['duration_sec'] ?? null,
            'rest_sec' => $validated['rest_sec'],
            'notes' => $validated['notes'] ?? null,
        ]);

        return back()->with('success', 'Đã cập nhật thông số bài tập trong giáo án.');
    }

    public function moveExercise(Request $request, WorkoutTemplateExercise $templateExercise)
    {
        $validated = $request->validate([
            'direction' => ['required', Rule::in(['up', 'down'])],
        ], [
            'direction.required' => 'Thiếu hướng di chuyển.',
            'direction.in' => 'Hướng di chuyển không hợp lệ.',
        ]);

        $items = WorkoutTemplateExercise::where('workout_template_id', $templateExercise->workout_template_id)
            ->orderBy('order_index')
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
        $tempOrder = $templateExercise->order_index;
        $templateExercise->update(['order_index' => $swapItem->order_index]);
        $swapItem->update(['order_index' => $tempOrder]);

        $this->reindexExercises($templateExercise->workout_template_id);

        return back()->with('success', 'Đã cập nhật thứ tự bài tập.');
    }

    public function removeExercise(WorkoutTemplateExercise $templateExercise)
    {
        $templateId = $templateExercise->workout_template_id;
        $templateExercise->delete();
        $this->reindexExercises($templateId);

        return back()->with('success', 'Đã xóa bài tập khỏi giáo án.');
    }

    private function reindexExercises(int $templateId): void
    {
        $items = WorkoutTemplateExercise::where('workout_template_id', $templateId)
            ->orderBy('order_index')
            ->orderBy('id')
            ->get();

        foreach ($items as $idx => $item) {
            $item->update(['order_index' => $idx + 1]);
        }
    }
}