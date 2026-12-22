@extends('layouts.admin')

@section('title', 'Đơn đăng ký PT')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Đơn đăng ký Personal Trainer</h2>
            <p class="text-xs text-gray-500 mt-0.5">Xem xét kinh nghiệm và mục tiêu của người dùng</p>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-emerald-50 text-emerald-700 border border-emerald-100 rounded-2xl px-4 py-3 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.pt-applications.index') }}"
            class="px-3.5 py-2 rounded-2xl text-xs font-semibold {{ $status === null ? 'bg-[#2d4a3e] text-white' : 'bg-white text-gray-600' }}">
            Tất cả
        </a>
        @foreach (['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'rejected' => 'Từ chối'] as $value => $label)
            <a href="{{ route('admin.pt-applications.index', ['status' => $value]) }}"
                class="px-3.5 py-2 rounded-2xl text-xs font-semibold {{ $status === $value ? 'bg-[#2d4a3e] text-white' : 'bg-white text-gray-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] uppercase tracking-wider text-gray-400">
                        <th class="py-3 px-3">Người dùng</th>
                        <th class="py-3 px-3">Kinh nghiệm</th>
                        <th class="py-3 px-3">Mục tiêu</th>
                        <th class="py-3 px-3">Trạng thái</th>
                        <th class="py-3 px-3 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($applications as $application)
                        <tr class="align-top">
                            <td class="py-4 px-3">
                                <div class="font-bold text-gray-900">{{ $application->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $application->user->email }}</div>
                            </td>
                            <td class="py-4 px-3 max-w-xs text-gray-700 whitespace-pre-line">{{ $application->experience }}</td>
                            <td class="py-4 px-3 max-w-xs text-gray-700 whitespace-pre-line">{{ $application->goal }}</td>
                            <td class="py-4 px-3">
                                @if ($application->status === 'approved')
                                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">Đã duyệt</span>
                                @elseif ($application->status === 'rejected')
                                    <span class="px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">Từ chối</span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">Chờ duyệt</span>
                                @endif
                            </td>
                            <td class="py-4 px-3 text-right">
                                @if ($application->status === 'pending')
                                    <div class="flex flex-col items-end gap-2">
                                        <form method="POST" action="{{ route('admin.pt-applications.approve', $application) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input name="admin_note" type="text" placeholder="Ghi chú"
                                                class="border border-gray-200 rounded-xl px-3 py-1.5 text-xs w-32">
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold">
                                                Duyệt
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.pt-applications.reject', $application) }}" class="flex gap-2">
                                            @csrf
                                            @method('PATCH')
                                            <input name="admin_note" type="text" placeholder="Lý do"
                                                class="border border-gray-200 rounded-xl px-3 py-1.5 text-xs w-32">
                                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-red-50 text-red-700 text-xs font-semibold">
                                                Từ chối
                                            </button>
                                        </form>
                                    </div>
                                @elseif ($application->admin_note)
                                    <span class="text-xs text-gray-500">{{ $application->admin_note }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-400 text-xs">Chưa có đơn đăng ký PT.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($applications->hasPages())
            <div class="mt-6">{{ $applications->links() }}</div>
        @endif
    </div>
</div>
@endsection
