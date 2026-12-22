@extends('layouts.admin')

@section('title', 'Quản lý Tài khoản')

@section('content')
@php($currentRole = $role ?? '')

<div class="space-y-6">
    <!-- Header & Role Tabs -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Quản lý Tài khoản Người dùng</h2>
            <p class="text-xs text-gray-500 mt-0.5">Phân quyền Admin / PT / User và kiểm soát trạng thái hoạt động</p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
            <a href="{{ route('admin.users.index') }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentRole === '' ? 'bg-[#2d4a3e] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Tất cả
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'admin']) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentRole === 'admin' ? 'bg-red-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                Admin
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'pt']) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentRole === 'pt' ? 'bg-[#2d4a3e] text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                PT
            </a>
            <a href="{{ route('admin.users.index', ['role' => 'user']) }}"
                class="px-3.5 py-2 rounded-2xl transition {{ $currentRole === 'user' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
                User
            </a>
        </div>
    </div>

    <!-- Search Card -->
    <form method="GET" action="{{ route('admin.users.index') }}"
        class="bg-white rounded-3xl p-4 shadow-sm flex flex-wrap gap-3 items-center">
        @if ($currentRole !== '')
            <input type="hidden" name="role" value="{{ $currentRole }}">
        @endif

        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Tìm tên hoặc email..."
            class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-sm flex-1 min-w-[220px] focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white transition">
        <button type="submit"
            class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
            Tìm kiếm
        </button>
        <a href="{{ route('admin.users.index') }}"
            class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-2xl text-xs font-semibold hover:bg-gray-200 transition">
            Đặt lại
        </a>
    </form>

    <!-- Table Card -->
    <div class="bg-white rounded-3xl p-6 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-400">
                        <th class="py-3 px-4">Tên</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Vai trò (Role)</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse ($users as $u)
                        <tr class="hover:bg-gray-50/60 transition align-middle">
                            <td class="py-4 px-4 font-bold text-gray-900 whitespace-nowrap">
                                {{ $u->name }}
                                @if ($u->id === auth()->id())
                                    <span
                                        class="text-[10px] bg-emerald-50 text-[#2d4a3e] px-2 py-0.5 rounded-full ml-1.5 font-bold">
                                        Bạn
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-4 text-gray-600">{{ $u->email }}</td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.users.update-role', $u) }}"
                                    class="flex items-center gap-1">
                                    @csrf
                                    @method('PATCH')
                                    <select name="role" onchange="this.form.submit()"
                                        class="border border-gray-200 rounded-xl px-3 py-1.5 text-xs font-semibold capitalize focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 {{ $u->role === 'admin' ? 'text-red-700 bg-red-50' : ($u->role === 'pt' ? 'text-[#2d4a3e] bg-emerald-50' : 'text-gray-700 bg-gray-50') }}"
                                        {{ $u->id === auth()->id() ? 'disabled' : '' }}>
                                        <option value="user" {{ $u->role === 'user' ? 'selected' : '' }}>User</option>
                                        <option value="pt" {{ $u->role === 'pt' ? 'selected' : '' }}>PT</option>
                                        <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    </select>
                                </form>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" {{ $u->id === auth()->id() ? 'disabled' : '' }}
                                        class="px-3 py-1 rounded-full text-xs font-semibold transition {{ $u->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-red-50 text-red-600 hover:bg-red-100' }} {{ $u->id === auth()->id() ? 'opacity-60 cursor-not-allowed' : '' }}">
                                        {{ $u->is_active ? '● Active' : '○ Locked' }}
                                    </button>
                                </form>
                            </td>

                            <td class="py-4 px-4 text-right text-xs text-gray-400 whitespace-nowrap">
                                Tham gia: {{ $u->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-gray-400 text-xs">
                                Không tìm thấy người dùng nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection