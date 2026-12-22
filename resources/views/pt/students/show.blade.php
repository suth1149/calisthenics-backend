@extends('layouts.pt')

@section('title', 'Chi tiết học viên')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <a href="{{ route('pt.students.index') }}" class="text-xs text-[#2d4a3e] hover:underline">&larr; Quay lại danh sách học viên</a>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight mt-1">{{ $student->name }}</h2>
            <p class="text-xs text-gray-500 mt-0.5">{{ $student->email }} · Đăng ký từ {{ $enrollment->started_at?->format('d/m/Y') ?? '—' }}</p>
        </div>
        @if($needsAttention)
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                Cảnh báo: Chưa tập &gt; 7 ngày
            </span>
        @else
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                Tập luyện đều đặn
            </span>
        @endif
    </div>

    @if($enrollment->note)
        <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-sm text-sm text-gray-700">
            <span class="font-semibold text-gray-900">Ghi chú đăng ký:</span> {{ $enrollment->note }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <h3 class="text-sm font-bold text-gray-900">Nhật ký tập luyện gần đây</h3>
        </div>
        @if($recentLogs->isEmpty())
            <div class="p-8 text-center text-sm text-gray-500">
                Học viên này chưa có buổi tập nào được ghi nhận.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Thời gian</th>
                            <th class="px-5 py-3 text-left font-semibold">Bài tập</th>
                            <th class="px-5 py-3 text-left font-semibold">Giáo án</th>
                            <th class="px-5 py-3 text-left font-semibold">Tổng reps</th>
                            <th class="px-5 py-3 text-left font-semibold">Thời lượng (giây)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($recentLogs as $log)
                            <tr>
                                <td class="px-5 py-3 text-gray-700">{{ $log->logged_at?->format('d/m/Y H:i') ?? '—' }}</td>
                                <td class="px-5 py-3 font-medium text-gray-900">{{ $log->exercise?->name ?? '—' }}</td>
                                <td class="px-5 py-3 text-gray-600">{{ $log->workoutTemplate?->title ?? '—' }}</td>
                                <td class="px-5 py-3 text-gray-700">{{ $log->total_reps ?? 0 }}</td>
                                <td class="px-5 py-3 text-gray-700">{{ $log->total_duration_sec ?? 0 }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
