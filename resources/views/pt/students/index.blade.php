@extends('layouts.pt')

@section('title', 'Học viên của tôi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Học viên của tôi</h2>
            <p class="text-xs text-gray-500 mt-0.5">Danh sách học viên đang đồng hành (active) và tiến độ tập luyện</p>
        </div>
        <a href="{{ route('pt.workout-templates.index') }}"
            class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
            Quản lý giáo án
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($students->isEmpty())
            <div class="p-8 text-center text-sm text-gray-500">
                Hiện chưa có học viên nào đang đăng ký theo bạn.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold">Học viên</th>
                            <th class="px-5 py-3 text-left font-semibold">Tổng buổi</th>
                            <th class="px-5 py-3 text-left font-semibold">7 ngày qua</th>
                            <th class="px-5 py-3 text-left font-semibold">Ngày tập cuối</th>
                            <th class="px-5 py-3 text-left font-semibold">Trạng thái</th>
                            <th class="px-5 py-3 text-right font-semibold">Chi tiết</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($students as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-gray-900">{{ $item['student']->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $item['student']->email }}</div>
                                </td>
                                <td class="px-5 py-4 text-gray-700">{{ $item['total_sessions'] }}</td>
                                <td class="px-5 py-4 text-gray-700">{{ $item['recent_sessions'] }}</td>
                                <td class="px-5 py-4 text-gray-700">
                                    {{ $item['last_workout_at'] ? $item['last_workout_at']->format('d/m/Y H:i') : 'Chưa tập' }}
                                </td>
                                <td class="px-5 py-4">
                                    @if($item['needs_attention'])
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                            Cảnh báo &gt; 7 ngày
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                                            Đều đặn
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('pt.students.show', $item['student']->id) }}"
                                        class="text-xs font-semibold text-[#2d4a3e] hover:underline">
                                        Xem nhật ký
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
