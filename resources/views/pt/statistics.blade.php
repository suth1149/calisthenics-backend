@extends('layouts.pt')

@section('title', 'Thống kê PT')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap justify-between items-end gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">Thống kê</h2>
                <p class="text-xs text-gray-500 mt-0.5">Tổng hợp học viên, nhật ký tập và giáo án của bạn</p>
            </div>
            <form method="GET" action="{{ route('pt.statistics') }}" class="flex items-end gap-2">
                <label for="period" class="text-xs font-semibold text-gray-600">
                    Khoảng thời gian
                    <select id="period" name="period"
                        class="block mt-1 rounded-xl border-gray-200 text-sm focus:border-[#2d4a3e] focus:ring-[#2d4a3e]">
                        @foreach ([7, 30, 90] as $days)
                            <option value="{{ $days }}" @selected($periodDays === $days)>{{ $days }} ngày gần nhất</option>
                        @endforeach
                    </select>
                </label>
                <button type="submit"
                    class="bg-[#2d4a3e] text-white px-4 py-2.5 rounded-xl text-xs font-semibold hover:bg-[#233b31] transition">
                    Áp dụng
                </button>
            </form>
        </div>

        <section class="space-y-3">
            <div>
                <h3 class="text-sm font-bold text-gray-800">Tình hình hiện tại</h3>
                <p class="text-xs text-gray-500 mt-1">Không thay đổi theo bộ lọc thời gian.</p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <article class="bg-white p-5 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Học viên active</p>
                    <p data-testid="stat-active-students" class="text-3xl font-extrabold text-gray-900 mt-3">{{ $stats['active_students'] }}</p>
                    <a href="{{ route('pt.students.index') }}" class="text-xs text-[#2d4a3e] font-semibold hover:underline">Danh sách học viên →</a>
                </article>
                <article class="bg-white p-5 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Đã kết thúc đồng hành</p>
                    <p data-testid="stat-inactive-students" class="text-3xl font-extrabold text-gray-900 mt-3">{{ $stats['inactive_students'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Học viên từng enrollment với bạn, hiện không còn active</p>
                </article>
                <article class="bg-white p-5 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Chưa có log quy về enrollment</p>
                    <p data-testid="stat-students-without-logs" class="text-3xl font-extrabold text-gray-900 mt-3">{{ $stats['students_without_logs'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Không bao gồm log không xác định được ngày bắt đầu enrollment</p>
                </article>
                <article class="bg-white p-5 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Cần quan tâm</p>
                    <p data-testid="stat-students-over-seven-days" class="text-3xl font-extrabold text-gray-900 mt-3">{{ $stats['students_over_seven_days'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Chưa có log được quy về enrollment hoặc log gần nhất quá 7 ngày</p>
                    <a href="{{ route('pt.students.index') }}" class="text-xs text-[#2d4a3e] font-semibold hover:underline">Theo dõi học viên →</a>
                </article>
            </div>
        </section>

        <section class="space-y-3">
            <div>
                <h3 class="text-sm font-bold text-gray-800">Trong {{ $periodDays }} ngày gần nhất</h3>
                <p class="text-xs text-gray-500 mt-1">
                    Từ {{ $periodStart->format('d/m/Y') }} đến hôm nay. Log chỉ được tính cho học viên đang active, có ngày bắt đầu enrollment và có `logged_at` từ ngày đó trở đi.
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <article class="bg-[#2d4a3e] text-white p-5 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold text-emerald-200 uppercase tracking-wider">Lượt ghi nhật ký</p>
                    <p data-testid="stat-log-entries" class="text-3xl font-extrabold mt-3">{{ $stats['log_entries_in_period'] }}</p>
                    <p class="text-xs text-emerald-100 mt-1">Số bản ghi workout log, không đồng nghĩa số buổi hoàn thành</p>
                </article>
                <article class="bg-white p-5 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Học viên mới active</p>
                    <p data-testid="stat-new-students" class="text-3xl font-extrabold text-gray-900 mt-3">{{ $stats['new_students_in_period'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Enrollment active bắt đầu trong kỳ</p>
                </article>
                <article class="bg-white p-5 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Không log trong kỳ</p>
                    <p data-testid="stat-students-without-period-logs" class="text-3xl font-extrabold text-gray-900 mt-3">{{ $stats['students_without_logs_in_period'] }}</p>
                    <p class="text-xs text-gray-500 mt-1">Trên tổng {{ $stats['active_students'] }} học viên active hiện tại</p>
                </article>
                <article class="bg-white p-5 rounded-3xl shadow-sm">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Log / học viên active</p>
                    <p data-testid="stat-average-log-entries" class="text-3xl font-extrabold text-gray-900 mt-3">{{ number_format($stats['average_log_entries_per_active_student'], 1) }}</p>
                    <p class="text-xs text-gray-500 mt-1">Trung bình số bản ghi trong kỳ</p>
                </article>
            </div>
        </section>

        <section class="bg-white rounded-3xl p-6 shadow-sm">
            <div class="flex flex-wrap justify-between items-start gap-3 mb-4">
                <div>
                    <h3 class="font-bold text-gray-900">Xu hướng nhật ký tập</h3>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $periodDays === 90 ? 'Tổng log theo tuần' : 'Tổng log theo ngày' }} · đơn vị: bản ghi workout log
                    </p>
                </div>
                <span class="text-xs text-gray-500">Tổng {{ $chartTotal }} log</span>
            </div>

            @if ($chartTotal === 0)
                <div class="py-12 text-center text-sm text-gray-500" data-testid="activity-chart-empty">
                    Chưa có nhật ký tập hợp lệ trong khoảng thời gian đã chọn.
                </div>
            @else
                @php
                    $plotLeft = 48;
                    $plotTop = 20;
                    $plotWidth = 770;
                    $plotHeight = 190;
                    $slotCount = count($chartData);
                    $slotWidth = $plotWidth / max($slotCount, 1);
                    $barWidth = max(3, min(28, $slotWidth * 0.64));
                    $maxValue = max(1, max(array_column($chartData, 'count')));
                    $labelEvery = max(1, (int) ceil($slotCount / 7));
                @endphp
                <div class="overflow-x-auto" role="img" aria-label="Biểu đồ cột thể hiện {{ $chartTotal }} lượt ghi nhật ký tập trong {{ $periodDays }} ngày">
                    <svg class="w-full min-w-[600px]" viewBox="0 0 840 260" preserveAspectRatio="none" aria-hidden="true">
                        @for ($gridIndex = 0; $gridIndex <= 2; $gridIndex++)
                            @php
                                $gridY = $plotTop + $plotHeight - ($plotHeight * $gridIndex / 2);
                                $gridValue = (int) round($maxValue * $gridIndex / 2);
                            @endphp
                            <line x1="{{ $plotLeft }}" y1="{{ $gridY }}" x2="{{ $plotLeft + $plotWidth }}" y2="{{ $gridY }}" stroke="#e5e7eb" stroke-width="1" />
                            <text x="{{ $plotLeft - 8 }}" y="{{ $gridY + 3 }}" text-anchor="end" fill="#6b7280" font-size="10">
                                {{ $gridValue }}
                            </text>
                        @endfor
                        @foreach ($chartData as $index => $point)
                            @php
                                $barHeight = $point['count'] > 0 ? max(2, ($point['count'] / $maxValue) * $plotHeight) : 0;
                                $x = $plotLeft + ($index * $slotWidth) + (($slotWidth - $barWidth) / 2);
                                $y = $plotTop + $plotHeight - $barHeight;
                            @endphp
                            @if ($barHeight > 0)
                                <rect x="{{ $x }}" y="{{ $y }}" width="{{ $barWidth }}" height="{{ $barHeight }}" rx="3" fill="#2d4a3e">
                                    <title>{{ $point['label'] }}: {{ $point['count'] }} log</title>
                                </rect>
                            @endif
                            @if ($index % $labelEvery === 0 || $index === $slotCount - 1)
                                <text x="{{ $plotLeft + ($index * $slotWidth) + ($slotWidth / 2) }}" y="235" text-anchor="middle" fill="#6b7280" font-size="10">
                                    {{ $point['label'] }}
                                </text>
                            @endif
                        @endforeach
                    </svg>
                </div>
            @endif
        </section>

        <section class="bg-white rounded-3xl p-6 shadow-sm">
            <div class="flex flex-wrap justify-between items-start gap-3 mb-4">
                <div>
                    <h3 class="font-bold text-gray-900">Hiệu quả giáo án</h3>
                    <p class="text-xs text-gray-500 mt-1">Giáo án của tài khoản PT hiện tại và các lượt gán còn lưu</p>
                </div>
                <a href="{{ route('pt.workout-templates.index') }}" class="text-xs text-[#2d4a3e] font-semibold hover:underline">Quản lý giáo án →</a>
            </div>
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="rounded-2xl bg-gray-50 p-4">
                    <p class="text-xs text-gray-500">Tổng giáo án</p>
                    <p data-testid="stat-total-templates" class="text-2xl font-extrabold text-gray-900 mt-2">{{ $stats['total_templates'] }}</p>
                </div>
                <div class="rounded-2xl bg-gray-50 p-4">
                    <p class="text-xs text-gray-500">Công khai</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-2">{{ $stats['public_templates'] }}</p>
                </div>
                <div class="rounded-2xl bg-gray-50 p-4">
                    <p class="text-xs text-gray-500">Riêng tư</p>
                    <p class="text-2xl font-extrabold text-gray-900 mt-2">{{ $stats['private_templates'] }}</p>
                </div>
                <div class="rounded-2xl bg-gray-50 p-4">
                    <p class="text-xs text-gray-500">Lượt gán hiện tại</p>
                    <p data-testid="stat-current-assignments" class="text-2xl font-extrabold text-gray-900 mt-2">{{ $stats['current_assignments'] }}</p>
                </div>
                <div class="rounded-2xl bg-gray-50 p-4">
                    <p class="text-xs text-gray-500">Học viên active được gán giáo án đang hoạt động</p>
                    <p data-testid="stat-assigned-active-students" class="text-2xl font-extrabold text-gray-900 mt-2">{{ $stats['assigned_active_students'] }}</p>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-4">
                Pivot hiện lưu quan hệ gán đang tồn tại, không lưu lịch sử đã gỡ; vì vậy đây không phải số lượt gán phát sinh trong kỳ.
            </p>
        </section>
    </div>
@endsection
