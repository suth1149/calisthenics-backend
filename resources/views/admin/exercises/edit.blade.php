@extends('layouts.admin')

@section('title', 'Chỉnh sửa Bài tập')

@section('content')
@php($currentMeasurement = old('measurement_type', $exercise->measurement_type ?? 'reps'))

<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Chỉnh sửa bài tập</h2>
            <p class="text-xs text-gray-500 mt-0.5">
                Cập nhật thông số kỹ thuật cho <strong>{{ $exercise->name }}</strong>
            </p>
        </div>
        <a href="{{ route('admin.exercises.index') }}"
           class="text-xs font-semibold text-gray-500 hover:text-gray-800 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form action="{{ route('admin.exercises.update', $exercise) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tên bài tập (*)</label>
                <input type="text" name="name" value="{{ old('name', $exercise->name) }}" required
                       placeholder="Ví dụ: Diamond Push-up"
                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nhóm cơ / Danh mục (*)</label>
                    <select name="category_id" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}"
                                {{ (string) old('category_id', $exercise->category_id) === (string) $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Cấp độ (*)</label>
                    @php($currentDifficulty = old('difficulty', $exercise->difficulty))
                    <select name="difficulty"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                        <option value="beginner" {{ $currentDifficulty === 'beginner' ? 'selected' : '' }}>Beginner (Mới tập)</option>
                        <option value="intermediate" {{ $currentDifficulty === 'intermediate' ? 'selected' : '' }}>Intermediate (Trung cấp)</option>
                        <option value="advanced" {{ $currentDifficulty === 'advanced' ? 'selected' : '' }}>Advanced (Nâng cao)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nhóm cơ tác động</label>
                    <input type="text" name="target_muscles" value="{{ old('target_muscles', $exercise->target_muscles) }}"
                           placeholder="VD: Ngực, Tay sau"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kiểu đo lường (*)</label>
                    <select name="measurement_type" id="measurement_type"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                        <option value="reps" {{ $currentMeasurement === 'reps' ? 'selected' : '' }}>Reps (Số lần)</option>
                        <option value="duration" {{ $currentMeasurement === 'duration' ? 'selected' : '' }}>Duration (Giây)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Số Sets (*)</label>
                    <input type="number" name="default_sets" value="{{ old('default_sets', $exercise->default_sets) }}" min="1" max="20" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div id="reps_field" class="{{ $currentMeasurement === 'duration' ? 'hidden' : '' }}">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Số Reps</label>
                    <input type="number" name="default_reps" value="{{ old('default_reps', $exercise->default_reps ?? 10) }}" min="1" max="500"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div id="duration_field" class="{{ $currentMeasurement === 'reps' ? 'hidden' : '' }}">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Giữ (giây)</label>
                    <input type="number" name="default_duration_sec" value="{{ old('default_duration_sec', $exercise->default_duration_sec ?? 30) }}" min="1" max="3600"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nghỉ (giây)</label>
                    <input type="number" name="default_rest_sec" value="{{ old('default_rest_sec', $exercise->default_rest_sec ?? 60) }}" min="0" max="600"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Link Video / GIF minh họa</label>
                <input type="url" name="video_url" value="{{ old('video_url', $exercise->video_url) }}"
                       placeholder="https://example.com/demo.gif"
                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mô tả chi tiết / Hướng dẫn form</label>
                <textarea name="description" rows="3" placeholder="Giữ lưng thẳng, khép cùi trỏ..."
                          class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">{{ old('description', $exercise->description) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                       {{ old('is_active', $exercise->is_active) ? 'checked' : '' }}
                       class="w-4 h-4 text-[#2d4a3e] rounded border-gray-300 focus:ring-[#2d4a3e]">
                <label for="is_active" class="text-xs font-semibold text-gray-700">Hiển thị trên App (Active)</label>
            </div>

            <div class="flex justify-end gap-3 pt-4">
                <a href="{{ route('admin.exercises.index') }}"
                   class="bg-gray-100 text-gray-700 px-5 py-3 rounded-2xl text-xs font-semibold hover:bg-gray-200 transition">
                    Hủy
                </a>
                <button type="submit"
                        class="bg-[#2d4a3e] text-white px-6 py-3 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-md">
                    Cập nhật bài tập
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const selectEl = document.getElementById('measurement_type');
        const repsField = document.getElementById('reps_field');
        const durationField = document.getElementById('duration_field');

        if (!selectEl || !repsField || !durationField) return;

        function toggleMeasurementFields() {
            if (selectEl.value === 'duration') {
                repsField.classList.add('hidden');
                durationField.classList.remove('hidden');
            } else {
                repsField.classList.remove('hidden');
                durationField.classList.add('hidden');
            }
        }

        selectEl.addEventListener('change', toggleMeasurementFields);
    })();
</script>
@endsection