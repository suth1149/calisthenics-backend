@extends('layouts.admin')

@section('title', 'Chỉnh sửa Bài tập trong Giáo án')

@section('content')
@php($template = $templateExercise->template)

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Chỉnh sửa bài tập trong giáo án</h2>
            <p class="text-xs text-gray-500 mt-0.5">
                Giáo án: <strong>{{ $template->title ?? '#' . $templateExercise->workout_template_id }}</strong> ·
                Thứ tự hiện tại: <strong>#{{ $templateExercise->sort_order }}</strong>
            </p>
        </div>

        <a href="{{ route('admin.workout-templates.show', $templateExercise->workout_template_id) }}"
           class="text-xs font-semibold text-gray-500 hover:text-gray-800 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Quay lại giáo án
        </a>
    </div>

    @if ($errors->any())
        <div class="bg-red-500 text-white px-5 py-3.5 rounded-2xl shadow-sm text-xs">
            <div class="font-bold mb-1">Vui lòng kiểm tra lại thông tin:</div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.workout-template-exercises.update', $templateExercise) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Bài tập (*)</label>
                <select name="exercise_id" id="template_exercise_select" required
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                    @foreach ($exercises as $ex)
                        <option value="{{ $ex->id }}"
                                data-measurement="{{ $ex->measurement_type ?? 'reps' }}"
                                {{ (string) old('exercise_id', $templateExercise->exercise_id) === (string) $ex->id ? 'selected' : '' }}>
                            {{ $ex->name }} ({{ $ex->category->name ?? 'N/A' }} · {{ strtoupper($ex->measurement_type ?? 'reps') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Số Sets (*)</label>
                    <input type="number" name="sets" value="{{ old('sets', $templateExercise->sets) }}" min="1" max="20" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div id="reps_box">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Số Reps</label>
                    <input type="number" name="reps" value="{{ old('reps', $templateExercise->reps) }}" min="1" max="500"
                           placeholder="VD: 12"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div id="duration_box">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Giữ (giây)</label>
                    <input type="number" name="duration_sec" value="{{ old('duration_sec', $templateExercise->duration_sec) }}" min="1" max="3600"
                           placeholder="VD: 30"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nghỉ (giây) (*)</label>
                    <input type="number" name="rest_sec" value="{{ old('rest_sec', $templateExercise->rest_sec) }}" min="0" max="600" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Ghi chú cho bài tập trong giáo án</label>
                <input type="text" name="notes" value="{{ old('notes', $templateExercise->notes) }}" maxlength="255"
                       placeholder="VD: Xuống chậm 3 giây, giữ đỉnh 1 giây..."
                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.workout-templates.show', $templateExercise->workout_template_id) }}"
                   class="bg-gray-100 text-gray-700 px-5 py-3 rounded-2xl text-xs font-semibold hover:bg-gray-200 transition">
                    Hủy
                </a>
                <button type="submit"
                        class="bg-[#2d4a3e] text-white px-6 py-3 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-md">
                    Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const selectEl = document.getElementById('template_exercise_select');
        const repsBox = document.getElementById('reps_box');
        const durationBox = document.getElementById('duration_box');

        if (!selectEl || !repsBox || !durationBox) return;

        function syncMeasurement() {
            const selected = selectEl.options[selectEl.selectedIndex];
            const mode = selected ? selected.getAttribute('data-measurement') : 'reps';

            if (mode === 'duration') {
                durationBox.classList.remove('hidden');
                repsBox.classList.add('hidden');
            } else {
                repsBox.classList.remove('hidden');
                durationBox.classList.add('hidden');
            }
        }

        selectEl.addEventListener('change', syncMeasurement);
        syncMeasurement();
    })();
</script>
@endsection