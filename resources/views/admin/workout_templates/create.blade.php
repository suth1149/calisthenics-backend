@extends('layouts.admin')

@section('title', 'Tạo Giáo án Mẫu mới')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Tạo giáo án mẫu mới</h2>
            <p class="text-xs text-gray-500 mt-0.5">Soạn thảo giáo án và thiết lập danh sách các bài tập chi tiết</p>
        </div>
        <a href="{{ route('admin.workout-templates.index') }}"
           class="text-xs font-semibold text-gray-500 hover:text-gray-800 flex items-center gap-1.5">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <form action="{{ route('admin.workout-templates.store') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Thông tin chung của Giáo án -->
        <div class="bg-white rounded-3xl p-8 shadow-sm space-y-5">
            <h3 class="text-sm font-bold text-[#2d4a3e] uppercase tracking-wider border-b border-gray-100 pb-3">1. Thông tin tổng quan giáo án</h3>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tên giáo án (*)</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="VD: Giáo án 15p Push cho người mới"
                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Cấp độ (*)</label>
                    <select name="level" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                        <option value="beginner" {{ old('level') === 'beginner' ? 'selected' : '' }}>Beginner (Mới tập)</option>
                        <option value="intermediate" {{ old('level') === 'intermediate' ? 'selected' : '' }}>Intermediate (Trung cấp)</option>
                        <option value="advanced" {{ old('level') === 'advanced' ? 'selected' : '' }}>Advanced (Nâng cao)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Thời lượng ước tính (phút) (*)</label>
                    <input type="number" name="estimated_minutes" value="{{ old('estimated_minutes', 15) }}" min="1" max="300" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mô tả chi tiết giáo án</label>
                <textarea name="description" rows="3" placeholder="Mục tiêu bài tập, dụng cụ cần thiết..."
                          class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-1">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                       class="w-4 h-4 text-[#2d4a3e] rounded border-gray-300 focus:ring-[#2d4a3e]">
                <label for="is_active" class="text-xs font-semibold text-gray-700">Hiển thị giáo án trên App (Active)</label>
            </div>
        </div>

        <!-- Chi tiết các bài tập trong giáo án (workout_template_exercise) -->
        <div class="bg-white rounded-3xl p-8 shadow-sm space-y-5">
            <div class="flex justify-between items-center border-b border-gray-100 pb-3">
                <h3 class="text-sm font-bold text-[#2d4a3e] uppercase tracking-wider">2. Danh sách bài tập trong giáo án</h3>
                <button type="button" id="add-exercise-btn"
                        class="bg-emerald-50 text-[#2d4a3e] hover:bg-emerald-100 px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-1.5">
                    <i class="fa-solid fa-plus"></i> Thêm bài tập
                </button>
            </div>

            <div id="exercise-list" class="space-y-4">
                <!-- Javascript sẽ tự chèn các dòng bài tập vào đây -->
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end gap-3 pt-2">
            <a href="{{ route('admin.workout-templates.index') }}"
               class="bg-gray-100 text-gray-700 px-6 py-3.5 rounded-2xl text-xs font-semibold hover:bg-gray-200 transition">
                Hủy
            </a>
            <button type="submit"
                    class="bg-[#2d4a3e] text-white px-8 py-3.5 rounded-2xl font-semibold text-sm hover:bg-[#233b31] transition shadow-md">
                Lưu giáo án mẫu
            </button>
        </div>
    </form>
</div>

<!-- Template HTML cho dòng bài tập động -->
<template id="exercise-row-template">
    <div class="exercise-item bg-gray-50 border border-gray-200 rounded-2xl p-4 space-y-3 transition">
        <div class="flex justify-between items-center gap-3">
            <span class="exercise-index text-xs font-bold text-[#2d4a3e] uppercase tracking-wider">Bài #1</span>
            <button type="button" class="remove-btn text-xs text-red-500 hover:text-red-700 font-semibold flex items-center gap-1">
                <i class="fa-solid fa-trash"></i> Xóa bài này
            </button>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Danh mục bài tập (*)</label>
                <select class="category-select w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
                    <option value="">-- Chọn danh mục --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Chọn bài tập (*)</label>
                <select name="exercises[INDEX][exercise_id]" required disabled
                        class="exercise-select w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 disabled:bg-gray-100 disabled:text-gray-400">
                    <option value="">-- Chọn danh mục trước --</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-3 gap-2">
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Sets (*)</label>
                <input type="number" name="exercises[INDEX][sets]" value="3" min="1" max="20" required
                       class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Reps</label>
                <input type="number" name="exercises[INDEX][reps]" value="10" min="1" max="500"
                       class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
            </div>
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Nghỉ (s)</label>
                <input type="number" name="exercises[INDEX][rest_sec]" value="60" min="0" max="600" required
                       class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
            </div>
        </div>

        <div>
            <input type="text" name="exercises[INDEX][notes]" placeholder="Ghi chú thêm cho bài này (VD: Nghỉ 90s nếu mệt, tập chậm 2s...)"
                   class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
        </div>
    </div>
</template>

<script>
    (function () {
        const allExercises = @json($exercises->map(fn ($ex) => ['id' => $ex->id, 'name' => $ex->name, 'category_id' => $ex->category_id])->values());
        let exerciseCount = 0;
        const listEl = document.getElementById('exercise-list');
        const templateEl = document.getElementById('exercise-row-template');
        const addBtn = document.getElementById('add-exercise-btn');

        function populateExercises(categorySelect, exerciseSelect) {
            const categoryId = categorySelect.value;
            exerciseSelect.innerHTML = '';

            if (!categoryId) {
                const opt = document.createElement('option');
                opt.value = '';
                opt.textContent = '-- Chọn danh mục trước --';
                exerciseSelect.appendChild(opt);
                exerciseSelect.disabled = true;
                return;
            }

            const filtered = allExercises.filter((ex) => String(ex.category_id) === String(categoryId));
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = filtered.length ? '-- Chọn bài tập --' : '-- Danh mục chưa có bài tập --';
            exerciseSelect.appendChild(placeholder);

            filtered.forEach((ex) => {
                const opt = document.createElement('option');
                opt.value = ex.id;
                opt.textContent = ex.name;
                exerciseSelect.appendChild(opt);
            });

            exerciseSelect.disabled = filtered.length === 0;
        }

        function addExerciseRow() {
            const html = templateEl.innerHTML.replace(/INDEX/g, exerciseCount);
            const div = document.createElement('div');
            div.innerHTML = html;
            const node = div.firstElementChild;

            const categorySelect = node.querySelector('.category-select');
            const exerciseSelect = node.querySelector('.exercise-select');
            categorySelect.addEventListener('change', function () {
                populateExercises(categorySelect, exerciseSelect);
            });

            node.querySelector('.remove-btn').addEventListener('click', function () {
                node.remove();
                updateIndexes();
            });

            listEl.appendChild(node);
            exerciseCount++;
            updateIndexes();
        }

        function updateIndexes() {
            const items = listEl.querySelectorAll('.exercise-item');
            items.forEach((item, idx) => {
                const label = item.querySelector('.exercise-index');
                if (label) label.textContent = `Bài #${idx + 1}`;
            });
        }

        addBtn.addEventListener('click', addExerciseRow);

        // Tự thêm sẵn 1 dòng đầu tiên khi mở trang
        addExerciseRow();
    })();
</script>
@endsection