<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Exercise;
use Illuminate\Http\Request;

class ExerciseController extends Controller
{
    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'difficulty' => ['required', 'in:beginner,intermediate,advanced'],
            'measurement_type' => ['nullable', 'in:reps,duration'],
            'default_sets' => ['required', 'integer', 'min:1', 'max:20'],
            'default_reps' => ['nullable', 'integer', 'min:1', 'max:500'],
            'default_duration_sec' => ['nullable', 'integer', 'min:1', 'max:3600'],
            'default_rest_sec' => ['nullable', 'integer', 'min:0', 'max:600'],
            'target_muscles' => ['nullable', 'string', 'max:255'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    private function validationMessages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên bài tập.',
            'name.string' => 'Tên bài tập phải là chuỗi ký tự.',
            'name.max' => 'Tên bài tập không được vượt quá 255 ký tự.',

            'category_id.required' => 'Vui lòng chọn danh mục bài tập.',
            'category_id.integer' => 'Danh mục bài tập không hợp lệ.',
            'category_id.exists' => 'Danh mục bài tập đã chọn không tồn tại trên hệ thống.',

            'difficulty.required' => 'Vui lòng chọn cấp độ bài tập.',
            'difficulty.in' => 'Cấp độ chỉ được chọn: beginner, intermediate hoặc advanced.',

            'measurement_type.in' => 'Kiểu đo lường chỉ được chọn: reps hoặc duration.',

            'default_sets.required' => 'Vui lòng nhập số sets mặc định.',
            'default_sets.integer' => 'Số sets mặc định phải là số nguyên.',
            'default_sets.min' => 'Số sets mặc định phải ít nhất là 1.',
            'default_sets.max' => 'Số sets mặc định không được vượt quá 20.',

            'default_reps.integer' => 'Số reps mặc định phải là số nguyên.',
            'default_reps.min' => 'Số reps mặc định phải ít nhất là 1.',
            'default_reps.max' => 'Số reps mặc định không được vượt quá 500.',

            'default_duration_sec.integer' => 'Thời gian giữ phải là số nguyên (giây).',
            'default_duration_sec.min' => 'Thời gian giữ phải ít nhất là 1 giây.',
            'default_duration_sec.max' => 'Thời gian giữ không được vượt quá 3600 giây.',

            'default_rest_sec.integer' => 'Thời gian nghỉ phải là số nguyên (giây).',
            'default_rest_sec.min' => 'Thời gian nghỉ không được nhỏ hơn 0 giây.',
            'default_rest_sec.max' => 'Thời gian nghỉ không được vượt quá 600 giây.',

            'target_muscles.max' => 'Nhóm cơ tác động không được vượt quá 255 ký tự.',

            'video_url.url' => 'Link video / GIF minh họa phải là đường dẫn URL hợp lệ (http:// hoặc https://).',
            'video_url.max' => 'Đường dẫn video không được vượt quá 500 ký tự.',
        ];
    }

    public function index(Request $request)
    {
        $status = $request->query('status');
        $categoryId = $request->query('category_id');
        $search = $request->query('search');

        $categories = Category::orderBy('sort_order')->get();

        $query = Exercise::with(['category', 'creator', 'reviewer']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%');
        }

        $exercises = $query->latest()->paginate(10)->withQueryString();

        return view('admin.exercises.index', compact(
            'exercises',
            'categories',
            'status',
            'categoryId',
            'search'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.exercises.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $measurementType = $validated['measurement_type'] ?? 'reps';

        Exercise::create([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'difficulty' => $validated['difficulty'],
            'measurement_type' => $measurementType,
            'default_sets' => $validated['default_sets'],
            'default_reps' => $measurementType === 'reps' ? ($validated['default_reps'] ?? 10) : null,
            'default_duration_sec' => $measurementType === 'duration' ? ($validated['default_duration_sec'] ?? 30) : null,
            'default_rest_sec' => $validated['default_rest_sec'] ?? 60,
            'target_muscles' => $validated['target_muscles'] ?? null,
            'video_url' => $validated['video_url'] ?? null,
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
            'is_active' => $request->boolean('is_active', false),
            'created_by' => $request->user()?->id,
            'reviewed_by' => null,
            'reviewed_at' => null,
        ]);

        return redirect()
            ->route('admin.exercises.index', ['status' => 'pending'])
            ->with('success', 'Đã thêm bài tập mới ở trạng thái chờ duyệt (Pending).');
    }

    public function edit(Exercise $exercise)
    {
        $categories = Category::orderBy('sort_order')->get();

        return view('admin.exercises.edit', compact('exercise', 'categories'));
    }

    public function update(Request $request, Exercise $exercise)
    {
        $validated = $request->validate(
            $this->validationRules(),
            $this->validationMessages()
        );

        $measurementType = $validated['measurement_type'] ?? ($exercise->measurement_type ?? 'reps');

        $exercise->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'difficulty' => $validated['difficulty'],
            'measurement_type' => $measurementType,
            'default_sets' => $validated['default_sets'],
            'default_reps' => $measurementType === 'reps' ? ($validated['default_reps'] ?? $exercise->default_reps) : null,
            'default_duration_sec' => $measurementType === 'duration' ? ($validated['default_duration_sec'] ?? $exercise->default_duration_sec) : null,
            'default_rest_sec' => $validated['default_rest_sec'] ?? $exercise->default_rest_sec,
            'target_muscles' => $validated['target_muscles'] ?? null,
            'video_url' => $validated['video_url'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $exercise->is_active,
        ]);

        return redirect()
            ->route('admin.exercises.index')
            ->with('success', "Đã cập nhật bài tập \"{$exercise->name}\".");
    }

    public function destroy(Exercise $exercise)
    {
        $name = $exercise->name;
        $exercise->delete();

        return redirect()
            ->route('admin.exercises.index')
            ->with('success', "Đã xóa bài tập \"{$name}\".");
    }

    public function toggleActive(Exercise $exercise)
    {
        $exercise->update([
            'is_active' => ! $exercise->is_active,
        ]);

        $stateText = $exercise->is_active ? 'hiển thị (Active)' : 'ẩn (Inactive)';

        return back()->with('success', "Đã chuyển bài tập \"{$exercise->name}\" sang trạng thái {$stateText}.");
    }

    public function approve(Request $request, Exercise $exercise)
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ], [
            'admin_note.max' => 'Ghi chú duyệt không được vượt quá 500 ký tự.',
        ]);

        $exercise->update([
            'status' => 'approved',
            'is_active' => true,
            'admin_note' => $validated['admin_note'] ?? $exercise->admin_note,
            'reviewed_by' => $request->user()?->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Đã duyệt bài tập \"{$exercise->name}\".");
    }

    public function reject(Request $request, Exercise $exercise)
    {
        $validated = $request->validate([
            'admin_note' => ['required', 'string', 'max:500'],
        ], [
            'admin_note.required' => 'Vui lòng nhập lý do từ chối bài tập.',
            'admin_note.max' => 'Lý do từ chối không được vượt quá 500 ký tự.',
        ]);

        $exercise->update([
            'status' => 'rejected',
            'is_active' => false,
            'admin_note' => $validated['admin_note'],
            'reviewed_by' => $request->user()?->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('success', "Đã từ chối bài tập \"{$exercise->name}\".");
    }
}