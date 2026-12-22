@extends('layouts.admin')

@section('title', 'Quản lý Chi tiết Bài tập trong Giáo án')

@section('content')
@php($currentTemplateId = $templateId ?? '')
@php($currentExerciseId = $exerciseId ?? '')

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Chi tiết Bài tập trong Giáo án (Workout Template
                Exercises)</h2>
            <p class="text-xs text-gray-500 mt-0.5">Quản lý toàn bộ danh sách bài tập, thứ tự và thông số kỹ thuật theo
                từng giáo án mẫu</p>
        </div>

        <a href="{{ route('admin.workout-templates.index') }}"
            class="bg-white text-gray-700 hover:bg-gray-50 px-4 py-2.5 rounded-2xl text-xs font-semibold shadow-sm inline-flex items-center gap-1.5 transition border border-gray-100">
            <i class="fa-solid fa-clipboard-list text-gray-500"></i> Quản lý Giáo án Mẫu
        </a>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('admin.workout-template-exercises.index') }}"
        class="bg-white rounded-3xl p-4 shadow-sm flex flex-wrap items-center gap-3">

        <select name="workout_template_id"
            class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-sm text-gray-700 flex-1 min-w-[200px] focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            <option value="">-- Tất cả Giáo án --</option>
            @foreach ($templates as $tpl)
                <option value="{{ $tpl->id }}" {{ (string) $currentTemplateId === (string) $tpl->id ? 'selected' : '' }}>
                    {{ $tpl->title }} ({{ strtoupper($tpl->difficulty) }})
                </option>
            @endforeach
        </select>

        <select name="exercise_id"
            class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-sm text-gray-700 flex-1 min-w-[200px] focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            <option value="">-- Tất cả Bài tập --</option>
            @foreach ($exercises as $ex)
                <option value="{{ $ex->id }}" {{ (string) $currentExerciseId === (string) $ex->id ? 'selected' : '' }}>
                    {{ $ex->name }}
                </option>
            @endforeach
        </select>

        <button type="submit"
            class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
            Lọc bài tập
        </button>

        @if(!empty($currentTemplateId) || !empty($currentExerciseId))
            <a href="{{ route('admin.workout-template-exercises.index') }}"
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
                        <th class="py-3 px-4">Thứ tự</th>
                        <th class="py-3 px-4">Giáo án</th>
                        <th class="py-3 px-4">Bài tập</th>
                        <th class="py-3 px-4">Thông số cài đặt</th>
                        <th class="py-3 px-4">Ghi chú</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse ($templateExercises as $item)
                        <tr class="hover:bg-gray-50/60 transition align-middle">
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span
                                    class="w-7 h-7 rounded-xl bg-gray-100 text-[#2d4a3e] text-xs font-bold inline-flex items-center justify-center border border-gray-200/60">
                                    #{{ $item->sort_index }}
                                </span>
                            </td>

                            <td class="py-4 px-4">
                                @if ($item->template)
                                    <a href="{{ route('admin.workout-templates.show', $item->workout_template_id) }}"
                                        class="font-bold text-gray-900 hover:text-[#2d4a3e] transition">
                                        {{ $item->template->title }}
                                    </a>
                                    <div class="text-[11px] text-gray-400 capitalize mt-0.5">
                                        Cấp độ: {{ $item->template->difficulty }}
                                    </div>
                                @else
                                    <span class="text-xs text-red-400">Giáo án đã bị xóa</span>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-bold text-gray-800">{{ $item->exercise->name ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-400 mt-0.5">
                                    {{ $item->exercise->category->name ?? 'N/A' }}
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-900">
                                    {{ $item->sets }} sets ×
                                    @if ($item->duration_sec)
                                        <span class="text-amber-700">{{ $item->duration_sec }}s (Giữ)</span>
                                    @else
                                        <span class="text-[#2d4a3e]">{{ $item->reps ?? 10 }} reps</span>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5">Nghỉ: {{ $item->rest_sec }}s</div>
                            </td>

                            <td class="py-4 px-4">
                                @if ($item->notes)
                                    <div class="text-xs text-gray-600 max-w-xs truncate">{{ $item->notes }}</div>
                                @else
                                    <span class="text-xs text-gray-300">-</span>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Đổi thứ tự lên/xuống -->
                                    <form method="POST" action="{{ route('admin.workout-template-exercises.move', $item) }}"
                                        class="inline-flex">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="up">
                                        <button type="submit"
                                            class="w-8 h-8 rounded-xl bg-gray-50 border border-gray-200 text-gray-600 hover:bg-gray-100 flex items-center justify-center text-xs transition"
                                            title="Lên">
                                            <i class="fa-solid fa-arrow-up"></i>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.workout-template-exercises.move', $item) }}"
                                        class="inline-flex">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="direction" value="down">
                                        <button type="submit"
                                            class="w-8 h-8 rounded-xl bg-gray-50 border border-gray-200 text-gray-600 hover:bg-gray-100 flex items-center justify-center text-xs transition"
                                            title="Xuống">
                                            <i class="fa-solid fa-arrow-down"></i>
                                        </button>
                                    </form>

                                    <!-- Sửa -->
                                    <a href="{{ route('admin.workout-template-exercises.edit', $item) }}"
                                        class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-100 flex items-center justify-center text-xs transition"
                                        title="Chỉnh sửa">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>

                                    <!-- Xóa -->
                                    <form method="POST"
                                        action="{{ route('admin.workout-template-exercises.destroy', $item) }}"
                                        onsubmit="return confirm('Xóa bài tập này khỏi giáo án?')" class="inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center text-xs transition"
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
                                Không tìm thấy bài tập nào trong giáo án mẫu.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($templateExercises->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">
                {{ $templateExercises->links() }}
            </div>
        @endif
    </div>
</div>
@endsection