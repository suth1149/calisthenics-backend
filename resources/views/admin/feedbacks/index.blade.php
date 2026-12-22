@extends('layouts.admin')

@section('title', 'Phản hồi & Yêu cầu từ App')

@section('content')
@php($currentType = $type ?? '')

<div class="space-y-6">
    <!-- Header & Filter Tabs -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Yêu cầu & Phản hồi từ App</h2>
            <p class="text-xs text-gray-500 mt-0.5">Tiếp nhận đề xuất bài tập, giải đáp thắc mắc và xử lý báo lỗi</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('admin.feedbacks.index') }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentType === '' ? 'bg-[#2d4a3e] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Tất cả loại
            </a>
            <a href="{{ route('admin.feedbacks.index', ['type' => 'exercise_request']) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentType === 'exercise_request' ? 'bg-[#2d4a3e] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Đề xuất Bài tập
            </a>
            <a href="{{ route('admin.feedbacks.index', ['type' => 'question']) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentType === 'question' ? 'bg-[#2d4a3e] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Hỏi đáp
            </a>
            <a href="{{ route('admin.feedbacks.index', ['type' => 'bug_report']) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentType === 'bug_report' ? 'bg-amber-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Báo lỗi
            </a>
        </div>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl p-6 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                        <th class="py-3 px-4">Người gửi</th>
                        <th class="py-3 px-4">Loại / Tiêu đề</th>
                        <th class="py-3 px-4">Nội dung</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4">Câu trả lời Admin</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse ($feedbacks as $fb)
                        <tr class="hover:bg-gray-50/60 transition align-top">
                            <td class="py-4 px-4 whitespace-nowrap">
                                <div class="font-bold text-gray-900">{{ $fb->user->name ?? 'Khách' }}</div>
                                <div class="text-[11px] text-gray-400 uppercase mt-0.5">{{ $fb->user->role ?? 'user' }}
                                </div>
                            </td>

                            <td class="py-4 px-4">
                                <span
                                    class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide
                                        {{ $fb->type === 'exercise_request' ? 'bg-emerald-50 text-[#2d4a3e]' : ($fb->type === 'bug_report' ? 'bg-amber-50 text-amber-700' : 'bg-gray-100 text-gray-700') }}">
                                    {{ $fb->type }}
                                </span>
                                <div class="font-bold text-gray-900 mt-1.5">{{ $fb->title }}</div>
                            </td>

                            <td class="py-4 px-4">
                                <div class="text-gray-600 max-w-xs leading-relaxed">{{ $fb->content }}</div>
                                <div class="text-[11px] text-gray-400 mt-1.5">{{ $fb->created_at->format('d/m/Y H:i') }}
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                @if ($fb->status === 'answered')
                                    <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        ● Answered
                                    </span>
                                @else
                                    <span class="bg-amber-50 text-amber-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        ● Pending
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-4 min-w-[220px]">
                                @if ($fb->reply)
                                    <div
                                        class="text-xs text-[#2d4a3e] font-medium bg-emerald-50/80 border border-emerald-100 p-3 rounded-2xl">
                                        {{ $fb->reply }}
                                    </div>
                                    <div class="text-[11px] text-gray-400 mt-1">
                                        Bởi {{ $fb->answerer->name ?? 'Admin' }} · {{ $fb->replied_at?->format('H:i d/m/Y') }}
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('admin.feedbacks.reply', $fb) }}" class="flex gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="reply" placeholder="Gõ câu trả lời..." required
                                            class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-1.5 text-xs w-full focus:outline-none focus:bg-white focus:ring-2 focus:ring-[#2d4a3e]/20">
                                        <button type="submit"
                                            class="bg-[#2d4a3e] text-white px-3 py-1.5 rounded-xl text-xs font-semibold hover:bg-[#233b31] transition shrink-0">
                                            Gửi
                                        </button>
                                    </form>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-2">
                                    @if ($fb->type === 'exercise_request')
                                        <a href="{{ route('admin.feedbacks.create-exercise', $fb) }}"
                                            class="bg-[#2d4a3e] text-white px-3 py-1.5 rounded-xl text-xs font-semibold hover:bg-[#233b31] transition">
                                            + Tạo bài tập
                                        </a>
                                    @endif

                                    <form method="POST" action="{{ route('admin.feedbacks.destroy', $fb) }}"
                                        onsubmit="return confirm('Xóa phản hồi này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 inline-flex items-center justify-center transition text-xs"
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
                                Chưa có phản hồi nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($feedbacks->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">
                {{ $feedbacks->links() }}
            </div>
        @endif
    </div>
</div>
@endsection