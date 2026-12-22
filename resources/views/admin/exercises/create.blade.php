@extends('layouts.admin')

@section('title', 'Thêm Bài tập mới')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">Thêm bài tập mới</h2>
                <p class="text-xs text-gray-500 mt-0.5">Tạo bài tập chuẩn vào thư viện chính thức cho CalisthenicsApp</p>
            </div>
            <a href="{{ route('admin.exercises.index') }}"
                class="text-xs font-semibold text-gray-500 hover:text-gray-800 flex items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-sm">
            <form action="{{ route('admin.exercises.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tên bài tập
                        (*)</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ví dụ: Diamond Push-up"
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nhóm cơ / Danh
                            mục (*)</label>
                        <select name="category_id" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Cấp độ
                            (*)</label>
                        <select name="difficulty"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                            <option value="beginner" {{ old('difficulty') === 'beginner' ? 'selected' : '' }}>Beginner (Mới
                                tập)</option>
                            <option value="intermediate" {{ old('difficulty') === 'intermediate' ? 'selected' : '' }}>
                                Intermediate (Trung cấp)</option>
                            <option value="advanced" {{ old('difficulty') === 'advanced' ? 'selected' : '' }}>Advanced (Nâng
                                cao)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Số Sets mặc định
                            (*)</label>
                        <input type="number" name="default_sets" value="{{ old('default_sets', 3) }}" min="1" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Số Reps mặc
                            định</label>
                        <input type="number" name="default_reps" value="{{ old('default_reps', 10) }}" min="1"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nghỉ giữa hiệp
                            (giây)</label>
                        <input type="number" name="default_rest_sec" value="{{ old('default_rest_sec', 60) }}" min="0"
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Link Video / GIF minh
                        họa</label>
                    <input type="url" name="video_url" value="{{ old('video_url') }}"
                        placeholder="https://example.com/demo.gif"
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mô tả chi tiết /
                        Hướng dẫn form</label>
                    <textarea name="description" rows="3" placeholder="Giữ lưng thẳng, khép cùi trỏ..."
                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">{{ old('description') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-4">
                    <a href="{{ route('admin.exercises.index') }}"
                        class="bg-gray-100 text-gray-700 px-5 py-3 rounded-2xl text-xs font-semibold hover:bg-gray-200 transition">
                        Hủy
                    </a>
                    <button type="submit"
                        class="bg-[#2d4a3e] text-white px-6 py-3 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-md">
                        Lưu bài tập
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection