@extends('layouts.admin')

@section('title', 'Quản lý Giáo án Mẫu')

@section('content')
@php($currentlevel = $level ?? '')

<div class="space-y-6">
    <!-- Header & Action -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Thư viện Giáo án Mẫu (Workout Templates)</h2>
            <p class="text-xs text-gray-500 mt-0.5">Quản lý danh sách các buổi tập được thiết kế sẵn cho người dùng</p>
        </div>
        <a href="{{ route('admin.workout-templates.create') }}"
            class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm inline-flex items-center gap-2">
            <i class="fa-solid fa-plus"></i> Tạo giáo án mới
        </a>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('admin.workout-templates.index') }}"
        class="bg-white rounded-3xl p-4 shadow-sm flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Tìm tên giáo án..."
            class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-sm flex-1 min-w-[200px] focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">

        <select name="level"
            class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            <option value="">Tất cả cấp độ</option>
            <option value="beginner" {{ $currentlevel === 'beginner' ? 'selected' : '' }}>Beginner (Mới tập)</option>
            <option value="intermediate" {{ $currentlevel === 'intermediate' ? 'selected' : '' }}>Intermediate (Trung
                cấp)</option>
            <option value="advanced" {{ $currentlevel === 'advanced' ? 'selected' : '' }}>Advanced (Nâng cao)
            </option>
        </select>

        <button type="submit"
            class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
            Lọc
        </button>

        @if(!empty($search) || !empty($level))
            <a href="{{ route('admin.workout-templates.index') }}"
                class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-2xl text-xs font-semibold hover:bg-gray-200 transition">
                Đặt lại
            </a>
        @endif
    </form>

    <!-- Data Table Card -->
    <div class="bg-white rounded-3xl p-6 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                        <th class="py-3 px-4">Tên Giáo án</th>
                        <th class="py-3 px-4">Cấp độ</th>
                        <th class="py-3 px-4">Thời lượng</th>
                        <th class="py-3 px-4">Số bài tập</th>
                        <th class="py-3 px-4">Trạng thái (App)</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse ($templates as $tpl)
                        <tr class="hover:bg-gray-50/60 transition align-top">
                            <td class="py-4 px-4">
                                <div class="font-bold text-gray-900">{{ $tpl->title }}</div>
                                @if ($tpl->description)
                                    <div class="text-xs text-gray-400 mt-0.5 max-w-sm truncate">{{ $tpl->description }}</div>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span
                                    class="px-3 py-1 rounded-full text-xs font-semibold capitalize
                                                    {{ $tpl->level === 'beginner' ? 'bg-emerald-50 text-emerald-700' : ($tpl->level === 'intermediate' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-600') }}">
                                    {{ $tpl->level }}
                                </span>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-800">{{ $tpl->estimated_minutes }} phút</div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="font-bold text-[#2d4a3e]">{{ $tpl->template_exercises_count }}</span>
                                <span class="text-xs text-gray-400">bài</span>
                                <a href="{{ route('admin.workout-templates.show', $tpl) }}"
                                    class="px-3 py-1.5 rounded-xl bg-emerald-50 text-[#2d4a3e] hover:bg-emerald-100 text-xs font-semibold transition">
                                    Chi tiết ({{ $tpl->template_exercises_count }})
                                </a>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.workout-templates.toggle-active', $tpl) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-3 py-1 rounded-full text-xs font-semibold transition {{ $tpl->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                        {{ $tpl->is_active ? '● Active' : '○ Inactive' }}
                                    </button>
                                </form>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.workout-templates.destroy', $tpl) }}"
                                        onsubmit="return confirm('Xóa giáo án này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition text-xs"
                                            title="Xóa">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 text-xs">
                                Chưa có giáo án mẫu nào. Bấm "+ Tạo giáo án mới" để bắt đầu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($templates->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">
                {{ $templates->links() }}
            </div>
        @endif
    </div>
</div>
@endsection