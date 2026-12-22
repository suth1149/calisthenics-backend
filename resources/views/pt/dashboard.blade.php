@extends('layouts.pt')

@section('title', 'Tổng quan PT')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">Tổng quan PT</h2>
                <p class="text-xs text-gray-500 mt-0.5">Tình hình học viên và giáo án của bạn</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('pt.students.index') }}"
                    class="bg-white text-gray-700 border border-gray-200 px-4 py-2 rounded-2xl text-xs font-semibold hover:bg-gray-50 transition shadow-sm">
                    Quản lý học viên
                </a>
                <a href="{{ route('pt.workout-templates.create') }}"
                    class="bg-[#2d4a3e] text-white px-4 py-2 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
                    + Tạo giáo án
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div class="bg-white p-5 rounded-3xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Học viên active</span>
                    <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="fa-solid fa-users"></i>
                    </span>
                </div>
                <div class="mt-4">
                    <div data-testid="dashboard-active-students" class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        {{ $stats['active_students'] }}
                    </div>
                    <a href="{{ route('pt.students.index') }}"
                        class="text-xs text-[#2d4a3e] font-semibold hover:underline mt-2 inline-block">
                        Xem danh sách học viên →
                    </a>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Cần quan tâm</span>
                    <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="fa-solid fa-clock"></i>
                    </span>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        {{ $stats['students_over_seven_days'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-2 inline-block">Chưa có log được quy về enrollment hoặc đã hơn 7 ngày</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-3xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Giáo án của bạn</span>
                    <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </span>
                </div>
                <div class="mt-4">
                    <div data-testid="dashboard-total-templates" class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        {{ $stats['total_templates'] }}
                    </div>
                    <span class="text-xs text-gray-500 mt-2 inline-block">
                        {{ $stats['active_templates'] }} đang hoạt động · {{ $stats['private_templates'] }} riêng tư
                    </span>
                </div>
            </div>

            <div class="bg-[#2d4a3e] text-white p-5 rounded-3xl shadow-md flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-bold text-emerald-200 uppercase tracking-wider">Nhật ký tập · 30 ngày</span>
                    <span class="w-8 h-8 rounded-xl bg-white/10 text-white flex items-center justify-center">
                        <i class="fa-solid fa-chart-line"></i>
                    </span>
                </div>
                <div class="mt-4">
                    <div data-testid="dashboard-log-entries" class="text-3xl font-extrabold text-white tracking-tight">
                        {{ $stats['log_entries_in_period'] }}
                    </div>
                    <a href="{{ route('pt.statistics') }}"
                        class="text-xs text-emerald-200 hover:underline mt-2 inline-block font-medium">
                        Xem thống kê →
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <section class="bg-white rounded-3xl p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
                    <div>
                        <h3 class="font-bold text-gray-900">Học viên cần quan tâm</h3>
                        <p class="text-xs text-gray-500 mt-1">Chưa có log được quy về enrollment hiện tại hoặc đã hơn 7 ngày</p>
                    </div>
                    <a href="{{ route('pt.students.index') }}"
                        class="text-xs text-[#2d4a3e] font-semibold hover:underline">Tất cả học viên</a>
                </div>
                <div class="divide-y divide-gray-100 text-sm">
                    @forelse ($attentionStudents as $item)
                        <a href="{{ route('pt.students.show', $item['student']->id) }}"
                            class="py-3 flex flex-wrap justify-between items-center gap-2 hover:bg-gray-50">
                            <span>
                                <span class="block font-semibold text-gray-800">{{ $item['student']->name }}</span>
                                <span class="block text-xs text-gray-400">{{ $item['student']->email }}</span>
                            </span>
                            <span class="text-xs text-amber-700 font-medium">
                                {{ $item['last_workout_at'] ? $item['last_workout_at']->format('d/m/Y') : 'Chưa có log được quy về enrollment' }}
                            </span>
                        </a>
                    @empty
                        <div class="py-8 text-center text-gray-500 text-sm">
                            Chưa có học viên cần quan tâm. Danh sách được cập nhật từ nhật ký thực tế.
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="bg-white rounded-3xl p-6 shadow-sm">
                <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
                    <div>
                        <h3 class="font-bold text-gray-900">Học viên mới</h3>
                        <p class="text-xs text-gray-500 mt-1">Đăng ký active gần đây</p>
                    </div>
                    <a href="{{ route('pt.students.index') }}"
                        class="text-xs text-[#2d4a3e] font-semibold hover:underline">Danh sách học viên</a>
                </div>
                <div class="divide-y divide-gray-100 text-sm">
                    @forelse ($recentStudents as $item)
                        <a href="{{ route('pt.students.show', $item['student']->id) }}"
                            class="py-3 flex flex-wrap justify-between items-center gap-2 hover:bg-gray-50">
                            <span>
                                <span class="block font-semibold text-gray-800">{{ $item['student']->name }}</span>
                                <span class="block text-xs text-gray-400">{{ $item['student']->email }}</span>
                            </span>
                            <span class="text-xs text-gray-500">
                                {{ $item['enrolled_at']?->format('d/m/Y') ?? 'Chưa rõ ngày đăng ký' }}
                            </span>
                        </a>
                    @empty
                        <div class="py-8 text-center text-gray-500 text-sm">
                            Bạn chưa có học viên active.
                            <a href="{{ route('pt.students.index') }}" class="text-[#2d4a3e] font-semibold hover:underline">
                                Xem danh sách
                            </a>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <section class="bg-white rounded-3xl p-6 shadow-sm">
            <div class="flex flex-wrap justify-between items-center gap-2 mb-4">
                <div>
                    <h3 class="font-bold text-gray-900">Giáo án mới tạo</h3>
                    <p class="text-xs text-gray-500 mt-1">Chỉ hiển thị giáo án do tài khoản PT này tạo</p>
                </div>
                <a href="{{ route('pt.workout-templates.index') }}"
                    class="text-xs text-[#2d4a3e] font-semibold hover:underline">Quản lý giáo án</a>
            </div>
            <div class="divide-y divide-gray-100 text-sm">
                @forelse ($recentTemplates as $template)
                    <a href="{{ route('pt.workout-templates.show', $template) }}"
                        class="py-3 flex flex-wrap justify-between items-center gap-3 hover:bg-gray-50">
                        <span>
                            <span class="block font-semibold text-gray-800">{{ $template->title }}</span>
                            <span class="block text-xs text-gray-400">
                                {{ $template->template_exercises_count }} bài tập · Tạo {{ $template->created_at->format('d/m/Y') }}
                            </span>
                        </span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $template->visibility === 'private' ? 'bg-purple-50 text-purple-700' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ $template->visibility === 'private' ? 'Riêng tư' : 'Công khai' }}
                        </span>
                    </a>
                @empty
                    <div class="py-8 text-center text-gray-500 text-sm">
                        Chưa có giáo án. <a href="{{ route('pt.workout-templates.create') }}" class="text-[#2d4a3e] font-semibold hover:underline">Tạo giáo án đầu tiên</a>.
                    </div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
