@extends('layouts.admin')

@section('title', 'Quản lý Bài tập')

@section('content')
@php($currentStatus = $status ?? '')

<div class="space-y-6">
    <!-- Header & Status Tabs -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Danh sách & Kiểm duyệt Bài tập</h2>
            <p class="text-xs text-gray-500 mt-0.5">Quản lý thư viện bài tập, trạng thái hiển thị và duyệt yêu cầu</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('admin.exercises.index', array_filter(['search' => $search ?? null, 'category_id' => $categoryId ?? null])) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentStatus === '' ? 'bg-[#2d4a3e] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Tất cả
            </a>
            <a href="{{ route('admin.exercises.index', array_filter(['status' => 'pending', 'search' => $search ?? null, 'category_id' => $categoryId ?? null])) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentStatus === 'pending' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Chờ duyệt
            </a>
            <a href="{{ route('admin.exercises.index', array_filter(['status' => 'approved', 'search' => $search ?? null, 'category_id' => $categoryId ?? null])) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentStatus === 'approved' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Đã duyệt
            </a>
            <a href="{{ route('admin.exercises.index', array_filter(['status' => 'rejected', 'search' => $search ?? null, 'category_id' => $categoryId ?? null])) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentStatus === 'rejected' ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Từ chối
            </a>
            <a href="{{ route('admin.exercises.create') }}"
                class="bg-[#2d4a3e] text-white px-4 py-2 rounded-2xl hover:bg-[#233b31] transition shadow-sm ml-1 inline-flex items-center gap-1.5">
                <i class="fa-solid fa-plus text-[11px]"></i> Thêm bài
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="{{ route('admin.exercises.index') }}"
        class="bg-white rounded-3xl p-4 shadow-sm flex flex-wrap items-center gap-3">
        @if ($currentStatus !== '')
            <input type="hidden" name="status" value="{{ $currentStatus }}">
        @endif

        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Tìm theo tên bài tập..."
            class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-sm flex-1 min-w-[200px] focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">

        <select name="category_id"
            class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
            <option value="">Tất cả danh mục</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) ($categoryId ?? '') === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>

        <button type="submit"
            class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
            Lọc
        </button>

        @if (!empty($search) || !empty($categoryId) || $currentStatus !== '')
            <a href="{{ route('admin.exercises.index') }}"
                class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-2xl text-xs font-semibold hover:bg-gray-200 transition">
                Đặt lại
            </a>
        @endif
    </form>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl p-6 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                        <th class="py-3 px-4">Bài tập</th>
                        <th class="py-3 px-4">Danh mục / Độ khó</th>
                        <th class="py-3 px-4">Người gửi</th>
                        <th class="py-3 px-4">Thông số</th>
                        <th class="py-3 px-4">Duyệt</th>
                        <th class="py-3 px-4">Hiển thị (App)</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse ($exercises as $exercise)
                        <tr class="hover:bg-gray-50/60 transition align-top">
                            <td class="py-4 px-4">
                                <div class="font-bold text-gray-900">{{ $exercise->name }}</div>
                                @if ($exercise->target_muscles)
                                    <div class="text-xs text-gray-400 mt-0.5">Cơ: {{ $exercise->target_muscles }}</div>
                                @endif
                                @if ($exercise->description)
                                    <div class="text-xs text-gray-500 mt-1 max-w-xs">{{ $exercise->description }}</div>
                                @endif
                                @if ($exercise->admin_note)
                                    <div class="text-xs text-[#2d4a3e] font-medium mt-1">Ghi chú: {{ $exercise->admin_note }}
                                    </div>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-800">{{ $exercise->category->name ?? 'N/A' }}</div>
                                <div class="text-xs text-gray-400 capitalize mt-0.5">{{ $exercise->difficulty }}</div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-medium text-gray-800">{{ $exercise->creator->name ?? 'N/A' }}</div>
                                <div class="text-[11px] text-gray-400 uppercase mt-0.5">{{ $exercise->creator->role ?? '' }}
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-800">
                                    {{ $exercise->default_sets }} sets ×
                                    @if ($exercise->measurement_type === 'duration')
                                        {{ $exercise->default_duration_sec }}s
                                    @else
                                        {{ $exercise->default_reps }} reps
                                    @endif
                                </div>
                                <div class="text-xs text-gray-400 mt-0.5">Nghỉ: {{ $exercise->default_rest_sec }}s</div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                @if ($exercise->status === 'approved')
                                    <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Approved
                                    </span>
                                @elseif ($exercise->status === 'rejected')
                                    <span class="bg-red-50 text-red-600 px-3 py-1 rounded-full text-xs font-semibold">
                                        Rejected
                                    </span>
                                @else
                                    <span class="bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Pending
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.exercises.toggle-active', $exercise) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-3 py-1 rounded-full text-xs font-semibold transition {{ $exercise->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                        {{ $exercise->is_active ? '● Active' : '○ Inactive' }}
                                    </button>
                                </form>
                            </td>

                            <td class="py-4 px-4 min-w-[260px] align-middle">
                                <div class="flex flex-col gap-2.5">
                                    {{-- Nhóm nút Sửa & Xóa luôn rõ ràng, dễ bấm --}}
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.exercises.edit', $exercise) }}"
                                            class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-100 flex items-center justify-center transition text-xs"
                                            title="Sửa">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        <form method="POST" action="{{ route('admin.exercises.destroy', $exercise) }}"
                                            onsubmit="return confirm('Xóa bài tập này?')" class="inline-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition text-xs"
                                                title="Xóa">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Form kiểm duyệt chỉ mở sẵn khi bài đang Pending để đỡ rối mắt --}}
                                    @if ($exercise->status === 'pending')
                                        <div class="pt-2 border-t border-gray-100 space-y-1.5">
                                            <form method="POST" action="{{ route('admin.exercises.approve', $exercise) }}"
                                                class="flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <input type="text" name="admin_note" placeholder="Ghi chú duyệt..."
                                                    class="bg-gray-50 border border-gray-200 rounded-xl px-2.5 py-1.5 text-xs flex-1 min-w-0 focus:outline-none focus:bg-white">
                                                <button type="submit"
                                                    class="bg-emerald-600 text-white px-3 py-1.5 rounded-xl text-xs font-semibold hover:bg-emerald-700 transition whitespace-nowrap shrink-0">
                                                    Duyệt
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.exercises.reject', $exercise) }}"
                                                class="flex items-center gap-1.5">
                                                @csrf
                                                @method('PATCH')
                                                <input type="text" name="admin_note" placeholder="Lý do từ chối..."
                                                    class="bg-gray-50 border border-gray-200 rounded-xl px-2.5 py-1.5 text-xs flex-1 min-w-0 focus:outline-none focus:bg-white">
                                                <button type="submit"
                                                    class="bg-red-500 text-white px-3 py-1.5 rounded-xl text-xs font-semibold hover:bg-red-600 transition whitespace-nowrap shrink-0">
                                                    Từ chối
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400 text-xs">
                                Không có bài tập nào trong mục này.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($exercises->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">
                {{ $exercises->links() }}
            </div>
        @endif
    </div>
</div>
@endsection