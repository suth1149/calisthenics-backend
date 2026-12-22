@extends('layouts.admin')

@section('title', 'Tạo bài tập từ Yêu cầu')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">Tạo bài tập từ Đề xuất của User/PT</h2>
                <p class="text-xs text-gray-500 mt-0.5">Chuẩn hóa thông số kỹ thuật và đưa vào thư viện chính thức</p>
            </div>
            <a href="{{ route('admin.feedbacks.index') }}"
                class="text-xs font-semibold text-gray-500 hover:text-gray-800 flex items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="bg-emerald-50/80 border border-emerald-100 rounded-3xl p-6 text-sm shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-[#2d4a3e]">Thông tin đề xuất ban đầu</div>
            <div class="text-gray-900 font-bold mt-1.5">Tiêu đề: {{ $feedback->title }}</div>
            <div class="text-gray-600 mt-1 leading-relaxed">Ghi chú: {{ $feedback->content }}</div>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-sm">
            <form method="POST" action="{{ route('admin.feedbacks.store-exercise', $feedback) }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tên bài tập
                        (*)</label>
                    <input type="text" name="name" value="{{ old('name', $feedback->title) }}" required
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Danh mục
                            (*)</label>
                        <select name="category_id" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Độ khó
                            (*)</label>
                        <select name="difficulty"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                            <option value="beginner" {{ old('difficulty') === 'beginner' ? 'selected' : '' }}>Beginner
                            </option>
                            <option value="intermediate" {{ old('difficulty') === 'intermediate' ? 'selected' : '' }}>
                                Intermediate</option>
                            <option value="advanced" {{ old('difficulty') === 'advanced' ? 'selected' : '' }}>Advanced
                            </option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nhóm cơ tác
                        động</label>
                    <input type="text" name="target_muscles" value="{{ old('target_muscles') }}"
                        placeholder="VD: Ngực, Tay sau"
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Kiểu đo lường
                            (*)</label>
                        <select name="measurement_type"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                            <option value="reps" {{ old('measurement_type') === 'reps' ? 'selected' : '' }}>Reps (Số lần)
                            </option>
                            <option value="duration" {{ old('measurement_type') === 'duration' ? 'selected' : '' }}>Duration
                                (Giây)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Số Sets mặc định
                            (*)</label>
                        <input type="number" name="default_sets" value="{{ old('default_sets', 3) }}" min="1" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Reps mặc
                            định</label>
                        <input type="number" name="default_reps" value="{{ old('default_reps', 10) }}" min="1"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Thời gian giữ
                            (giây)</label>
                        <input type="number" name="default_duration_sec" value="{{ old('default_duration_sec') }}" min="1"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Thời gian nghỉ
                            (giây)</label>
                        <input type="number" name="default_rest_sec" value="{{ old('default_rest_sec', 60) }}" min="0"
                            required
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Link Video hướng
                        dẫn</label>
                    <input type="url" name="video_url" value="{{ old('video_url') }}"
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mô tả kỹ
                        thuật</label>
                    <textarea name="description" rows="3"
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">{{ old('description', $feedback->content) }}</textarea>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-[#2d4a3e] text-white py-3.5 rounded-2xl font-semibold text-sm hover:bg-[#233b31] transition shadow-md">
                        Lưu bài tập & Hoàn tất Yêu cầu
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection