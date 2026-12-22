@extends('layouts.admin')

@section('title', 'Thêm Danh mục mới')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Thêm danh mục mới</h2>
            <p class="text-xs text-gray-500 mt-0.5">Tạo danh mục mới để nhóm các bài tập trên App</p>
        </div>
        <a href="{{ route('admin.categories.index') }}"
           class="text-xs font-semibold text-gray-500 hover:text-gray-800 flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i> Quay lại
        </a>
    </div>

    <div class="bg-white rounded-3xl p-8 shadow-sm">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tên danh mục (*)</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="VD: Push, Pull, Legs, Core"
                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Slug (để trống tự tạo)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" placeholder="VD: push-movements"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Thứ tự hiển thị</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Icon FontAwesome / Class icon</label>
                <input type="text" name="icon_url" value="{{ old('icon_url') }}" placeholder="VD: fa-solid fa-dumbbell"
                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mô tả ngắn</label>
                <textarea name="description" rows="3" placeholder="Mô tả nhóm bài tập này..."
                          class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">{{ old('description') }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', '1') ? 'checked' : '' }}
                       class="w-4 h-4 text-[#2d4a3e] rounded border-gray-300 focus:ring-[#2d4a3e]">
                <label for="is_active" class="text-xs font-semibold text-gray-700">Hiển thị ngay trên App (Active)</label>
            </div>

            <div class="pt-4">
                <button type="submit"
                        class="w-full bg-[#2d4a3e] text-white py-3.5 rounded-2xl font-semibold text-sm hover:bg-[#233b31] transition shadow-md">
                    Lưu danh mục
                </button>
            </div>
        </form>
    </div>
</div>
@endsection