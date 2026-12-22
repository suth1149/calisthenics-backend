<?php

namespace App\Http\Controllers\Pt;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\PtEnrollment;
use App\Models\User;
use App\Models\WorkoutTemplate;
use App\Models\WorkoutTemplateExercise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class WorkoutTemplateController extends Controller
{
    private function validateTemplate(Request $request): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'goal' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'estimated_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'is_active' => ['nullable', 'boolean'],
            'visibility' => ['required', 'in:public,private'],
            'assigned_users' => ['nullable', 'array'],
            'assigned_users.*' => ['integer', 'exists:users,id'],
            'exercises' => ['required', 'array', 'min:1'],
            'exercises.*.exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'exercises.*.sets' => ['required', 'integer', 'min:1', 'max:20'],
            'exercises.*.reps' => ['nullable', 'integer', 'min:1', 'max:500'],
            'exercises.*.duration_sec' => ['nullable', 'integer', 'min:1', 'max:3600'],
            'exercises.*.rest_sec' => ['required', 'integer', 'min:0', 'max:600'],
            'exercises.*.notes' => ['nullable', 'string', 'max:255'],
        ];

        if ($request->input('visibility') === 'private') {
            $rules['assigned_users'] = ['required', 'array', 'min:1'];
            $rules['assigned_users.*'] = [
                'required',
                'integer',
                Rule::exists('pt_enrollments', 'student_id')
                    ->where('pt_id', auth()->id())
                    ->where('status', 'active'),
            ];
        } else {
            $rules['assigned_users'] = ['nullable', 'array'];
        }

        $validated = $request->validate($rules, [
            'assigned_users.required' => 'Vui lòng chọn ít nhất một học viên cho giáo án riêng tư.',
            'assigned_users.min' => 'Vui lòng chọn ít nhất một học viên cho giáo án riêng tư.',
            'assigned_users.*.exists' => 'Có học viên được chọn không đang đăng ký đồng hành với bạn.',
        ]);

        $errors = [];
        foreach ($validated['exercises'] as $index => $item) {
            $hasReps = isset($item['reps']) && (int) $item['reps'] > 0;
            $hasDuration = isset($item['duration_sec']) && (int) $item['duration_sec'] > 0;
            if (! $hasReps && ! $hasDuration) {
                $errors["exercises.$index.reps"] = 'Mỗi bài tập cần có ít nhất số reps hoặc thời lượng (duration_sec). Khuyến nghị ghi chú progression/regression và lưu ý an toàn khớp/nghỉ ở ô ghi chú.';
            }
        }

        if (! empty($errors)) {
            throw ValidationException::withMessages($errors);
        }

        return $validated;
    }

    private function ensureOwner(WorkoutTemplate $template, Request $request): void
    {
        abort_unless(
            $template->created_by === $request->user()->id,
            403,
            'Bạn không có quyền quản lý giáo án này.'
        );
    }

    public function index(Request $request)
    {
        $templates = WorkoutTemplate::query()
            ->where('created_by', $request->user()->id)
            ->withCount('templateExercises')
            ->latest()
            ->paginate(10);

        return view('pt.workout_templates.index', compact('templates'));
    }

    public function create()
    {
        $exercises = Exercise::where('is_active', true)->orderBy('name')->get();

        $studentIds = PtEnrollment::query()
            ->where('pt_id', auth()->id())
            ->where('status', 'active')
            ->distinct()
            ->pluck('student_id');

        $students = User::query()
            ->whereIn('id', $studentIds)
            ->orderBy('name')
            ->get();

        return view('pt.workout_templates.create', compact('exercises', 'students'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTemplate($request);

        DB::transaction(function () use ($request, $validated) {
            $template = WorkoutTemplate::create([
                'title' => $validated['title'],
                'goal' => $validated['goal'] ?? null,
                'description' => $validated['description'] ?? null,
                'level' => $validated['level'],
                'estimated_minutes' => $validated['estimated_minutes'],
                'is_active' => $request->boolean('is_active', true),
                'visibility' => $validated['visibility'],
                'created_by' => $request->user()->id,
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

            if ($validated['visibility'] === 'private') {
                $template->assignedUsers()->sync($validated['assigned_users'] ?? []);
            }
        });

        return redirect()->route('pt.workout-templates.index')
            ->with('success', 'Đã tạo giáo án thành công.');
    }

    public function show(Request $request, WorkoutTemplate $workoutTemplate)
    {
        $this->ensureOwner($workoutTemplate, $request);
        $workoutTemplate->load(['templateExercises.exercise.category', 'assignedUsers']);

        $exercises = Exercise::where('is_active', true)->orderBy('name')->get();
        $studentIds = PtEnrollment::query()
            ->where('pt_id', $request->user()->id)
            ->where('status', 'active')
            ->distinct()
            ->pluck('student_id');

        $students = User::query()
            ->whereIn('id', $studentIds)
            ->orderBy('name')
            ->get();

        return view('pt.workout_templates.show', compact('workoutTemplate', 'exercises', 'students'));
    }

    public function update(Request $request, WorkoutTemplate $workoutTemplate)
    {
        $this->ensureOwner($workoutTemplate, $request);
        $validated = $this->validateTemplate($request);

        DB::transaction(function () use ($request, $validated, $workoutTemplate) {
            $workoutTemplate->update([
                'title' => $validated['title'],
                'goal' => $validated['goal'] ?? null,
                'description' => $validated['description'] ?? null,
                'level' => $validated['level'],
                'estimated_minutes' => $validated['estimated_minutes'],
                'is_active' => $request->boolean('is_active', true),
                'visibility' => $validated['visibility'],
            ]);

            $workoutTemplate->templateExercises()->delete();
            foreach ($validated['exercises'] as $index => $item) {
                WorkoutTemplateExercise::create([
                    'workout_template_id' => $workoutTemplate->id,
                    'exercise_id' => $item['exercise_id'],
                    'order_index' => $index + 1,
                    'sets' => $item['sets'],
                    'reps' => $item['reps'] ?? null,
                    'duration_sec' => $item['duration_sec'] ?? null,
                    'rest_sec' => $item['rest_sec'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            if ($validated['visibility'] === 'private') {
                $workoutTemplate->assignedUsers()->sync($validated['assigned_users'] ?? []);
            } else {
                $workoutTemplate->assignedUsers()->detach();
            }
        });

        return back()->with('success', 'Đã cập nhật giáo án.');
    }

    public function destroy(Request $request, WorkoutTemplate $workoutTemplate)
    {
        $this->ensureOwner($workoutTemplate, $request);
        $workoutTemplate->delete();

        return redirect()->route('pt.workout-templates.index')
            ->with('success', 'Đã xóa giáo án.');
    }

    public function toggleActive(Request $request, WorkoutTemplate $workoutTemplate)
    {
        $this->ensureOwner($workoutTemplate, $request);
        $workoutTemplate->update(['is_active' => ! $workoutTemplate->is_active]);

        return back()->with('success', 'Đã cập nhật trạng thái giáo án.');
    }
}
