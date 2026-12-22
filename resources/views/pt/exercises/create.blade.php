@extends('layouts.pt')

@section('title', 'Gửi bài tập')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Gửi đề xuất bài tập</h2>
            <p class="text-xs text-gray-500 mt-0.5">Bài tập sẽ được gửi tới Admin để kiểm duyệt</p>
        </div>
        <a href="{{ route('pt.exercises.index') }}" class="text-xs font-semibold text-gray-600 hover:text-[#2d4a3e]">← Quay lại</a>
    </div>

    <form method="POST" action="{{ route('pt.exercises.store') }}" class="bg-white rounded-3xl p-6 shadow-sm space-y-5">
        @csrf
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tên bài tập *</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Danh mục *</label>
                <select name="category_id" required class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Độ khó *</label>
                <select name="difficulty" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
                    <option value="beginner" @selected(old('difficulty')==='beginner')>Beginner</option>
                    <option value="intermediate" @selected(old('difficulty')==='intermediate')>Intermediate</option>
                    <option value="advanced" @selected(old('difficulty')==='advanced')>Advanced</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nhóm cơ tác động</label>
            <input type="text" name="target_muscles" value="{{ old('target_muscles') }}" placeholder="VD: Ngực, vai, tay sau"
                class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Đo lường *</label>
                <select name="measurement_type" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
                    <option value="reps">Số lần (Reps)</option>
                    <option value="duration">Thời gian (Giây)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Số hiệp mặc định *</label>
                <input type="number" name="default_sets" value="{{ old('default_sets', 3) }}" min="1" required
                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            <input type="number" name="default_reps" value="{{ old('default_reps', 10) }}" min="1" placeholder="Reps mặc định"
                class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
            <input type="number" name="default_duration_sec" value="{{ old('default_duration_sec') }}" min="1" placeholder="Giây giữ"
                class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
            <input type="number" name="default_rest_sec" value="{{ old('default_rest_sec', 60) }}" min="0" placeholder="Giây nghỉ"
                class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
        </div>
        <input type="url" name="video_url" value="{{ old('video_url') }}" placeholder="Link video/GIF hướng dẫn"
            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
        <textarea name="description" rows="4" placeholder="Mô tả và hướng dẫn kỹ thuật"
            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">{{ old('description') }}</textarea>
        <button type="submit"
            class="w-full bg-[#2d4a3e] text-white py-3.5 rounded-2xl text-sm font-semibold hover:bg-[#233b31] transition shadow-sm">
            Gửi đề xuất bài tập
        </button>
    </form>
</div>
@endsection
