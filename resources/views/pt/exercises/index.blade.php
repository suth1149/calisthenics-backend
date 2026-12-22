@extends('layouts.pt')

@section('title', 'Bài tập đã gửi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Bài tập đã gửi</h2>
            <p class="text-xs text-gray-500 mt-0.5">Theo dõi trạng thái duyệt bài tập do bạn đề xuất</p>
        </div>
        <a href="{{ route('pt.exercises.create') }}"
            class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
            + Gửi đề xuất bài tập
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                        <th class="py-3 px-4">Tên bài tập</th>
                        <th class="py-3 px-4">Danh mục</th>
                        <th class="py-3 px-4">Độ khó</th>
                        <th class="py-3 px-4">Thông số mặc định</th>
                        <th class="py-3 px-4">Trạng thái duyệt</th>
                        <th class="py-3 px-4">Ghi chú Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse ($exercises as $exercise)
                        <tr class="hover:bg-gray-50/60 transition align-middle">
                            <td class="py-4 px-4 font-bold text-gray-900">{{ $exercise->name }}</td>
                            <td class="py-4 px-4 text-gray-600">{{ $exercise->category->name ?? 'N/A' }}</td>
                            <td class="py-4 px-4 capitalize">{{ $exercise->difficulty }}</td>
                            <td class="py-4 px-4">
                                {{ $exercise->default_sets }} sets ×
                                {{ $exercise->measurement_type === 'duration' ? $exercise->default_duration_sec.'s' : $exercise->default_reps.' reps' }}
                                (Nghỉ {{ $exercise->default_rest_sec }}s)
                            </td>
                            <td class="py-4 px-4">
                                @if ($exercise->status === 'approved')
                                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Đã duyệt</span>
                                @elseif ($exercise->status === 'rejected')
                                    <span class="px-3 py-1 rounded-full bg-red-50 text-red-600 text-xs font-semibold">Từ chối</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">Chờ duyệt</span>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-gray-600">{{ $exercise->admin_note ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-gray-400 text-xs">
                                Bạn chưa gửi bài tập nào. Hãy tạo đề xuất bài tập mới.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($exercises->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">{{ $exercises->links() }}</div>
        @endif
    </div>
</div>
@endsection
