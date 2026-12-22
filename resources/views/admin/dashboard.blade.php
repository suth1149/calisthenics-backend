@extends('layouts.admin')

@section('title', 'Tổng quan Hệ thống')

@section('content')
    <div class="space-y-6">

        <!-- Actions Header -->
        <div class="flex justify-between items-center">
            <h2 class="text-lg font-bold text-gray-800">Thống kê nhanh</h2>
            <div class="flex gap-3">
                <a href="{{ route('admin.exercises.create') }}"
                    class="bg-[#2d4a3e] text-white px-4 py-2 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
                    + Thêm bài tập
                </a>
                <a href="{{ route('admin.categories.create') }}"
                    class="bg-white text-gray-700 border border-gray-200 px-4 py-2 rounded-2xl text-xs font-semibold hover:bg-gray-50 transition shadow-sm">
                    + Thêm danh mục
                </a>
            </div>
        </div>

        <!-- Top Stats Cards (Claymorphism Style) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Card 1 -->
            <div class="bg-white p-5 rounded-3xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Bài tập (Active/Tổng)</span>
                    <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-dumbbell"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        {{ $stats['active_exercises'] }} <span class="text-sm font-normal text-gray-400">/
                            {{ $stats['total_exercises'] }}</span>
                    </div>
                    <a href="{{ route('admin.exercises.index') }}"
                        class="text-xs text-[#2d4a3e] font-semibold hover:underline mt-2 inline-block">
                        Quản lý thư viện →
                    </a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white p-5 rounded-3xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Danh mục</span>
                    <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        {{ $stats['total_categories'] }}
                    </div>
                    <a href="{{ route('admin.categories.index') }}"
                        class="text-xs text-[#2d4a3e] font-semibold hover:underline mt-2 inline-block">
                        Quản lý danh mục →
                    </a>
                </div>
            </div>

            <!-- Card 3 (Highlight Accent Card) -->
            <div class="bg-[#2d4a3e] text-white p-5 rounded-3xl shadow-md flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-bold text-emerald-200 uppercase tracking-wider">Yêu cầu chờ duyệt</span>
                    <div class="w-8 h-8 rounded-xl bg-white/10 text-white flex items-center justify-center text-xs">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-extrabold text-white tracking-tight">
                        {{ $stats['pending_feedbacks'] }}
                    </div>
                    <a href="{{ route('admin.feedbacks.index', ['status' => 'pending']) }}"
                        class="text-xs text-emerald-200 hover:underline mt-2 inline-block font-medium">
                        Xem hàng đợi →
                    </a>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="bg-white p-5 rounded-3xl shadow-sm flex flex-col justify-between">
                <div class="flex justify-between items-start">
                    <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tài khoản (PT/Tổng)</span>
                    <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xs">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="mt-4">
                    <div class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        {{ $stats['pt_count'] }} <span class="text-sm font-normal text-gray-400">/
                            {{ $stats['total_users'] }}</span>
                    </div>
                    <a href="{{ route('admin.users.index') }}"
                        class="text-xs text-[#2d4a3e] font-semibold hover:underline mt-2 inline-block">
                        Quản lý tài khoản →
                    </a>
                </div>
            </div>
        </div>

        <!-- 2 Grids Dữ liệu gần đây -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Feedbacks Card -->
            <div class="bg-white rounded-3xl p-6 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-900">Yêu cầu / Phản hồi mới chờ xử lý</h3>
                    <a href="{{ route('admin.feedbacks.index') }}"
                        class="text-xs text-[#2d4a3e] font-semibold hover:underline">Tất cả</a>
                </div>

                <div class="divide-y divide-gray-100 text-sm">
                    @forelse ($pendingFeedbacks as $fb)
                        <div class="py-3 flex justify-between items-center gap-3">
                            <div>
                                <span
                                    class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-purple-100 text-purple-800 uppercase">
                                    {{ $fb->type }}
                                </span>
                                <div class="font-bold text-gray-800 mt-1">{{ $fb->title }}</div>
                                <div class="text-xs text-gray-400">Bởi {{ $fb->user->name ?? 'User' }} ·
                                    {{ $fb->created_at->diffForHumans() }}</div>
                            </div>
                            @if ($fb->type === 'exercise_request')
                                <a href="{{ route('admin.feedbacks.create-exercise', $fb) }}"
                                    class="bg-[#2d4a3e] text-white px-3 py-1.5 rounded-xl text-xs font-semibold hover:bg-[#233b31] transition shrink-0">
                                    + Tạo bài
                                </a>
                            @else
                                <a href="{{ route('admin.feedbacks.index') }}"
                                    class="border border-gray-200 text-gray-700 px-3 py-1.5 rounded-xl text-xs font-semibold hover:bg-gray-50 transition shrink-0">
                                    Trả lời
                                </a>
                            @endif
                        </div>
                    @empty
                        <div class="py-8 text-center text-gray-400 text-xs">Không có phản hồi nào đang chờ xử lý.</div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Exercises Card -->
            <div class="bg-white rounded-3xl p-6 shadow-sm">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold text-gray-900">Bài tập mới cập nhật</h3>
                    <a href="{{ route('admin.exercises.index') }}"
                        class="text-xs text-[#2d4a3e] font-semibold hover:underline">Tất cả</a>
                </div>

                <div class="divide-y divide-gray-100 text-sm">
                    @forelse ($recentExercises as $ex)
                        <div class="py-3 flex justify-between items-center gap-3">
                            <div>
                                <div class="font-bold text-gray-800">{{ $ex->name }}</div>
                                <div class="text-xs text-gray-400">
                                    {{ $ex->category->name ?? 'N/A' }} · <span class="capitalize">{{ $ex->difficulty }}</span>
                                </div>
                            </div>
                            <span
                                class="px-3 py-1 rounded-full text-xs font-semibold {{ $ex->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-500' }}">
                                {{ $ex->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    @empty
                        <div class="py-8 text-center text-gray-400 text-xs">Chưa có bài tập nào.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
@endsection