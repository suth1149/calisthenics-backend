@extends('layouts.admin')

@section('title', 'Quản lý Danh mục')

@section('content')
    <div class="space-y-6">
        <!-- Header Page & Action -->
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">Danh mục Bài tập</h2>
                <p class="text-xs text-gray-500 mt-0.5">Quản lý và phân loại các nhóm bài tập trong hệ thống</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
                class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Thêm danh mục
            </a>
        </div>

        <!-- Data Table Container -->
        <div class="bg-white rounded-3xl p-6 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="border-b border-gray-100 text-[11px] font-bold uppercase tracking-wider text-gray-400 pb-3">
                            <th class="py-3 px-4 w-16">Thứ tự</th>
                            <th class="py-3 px-4">Tên danh mục</th>
                            <th class="py-3 px-4">Slug</th>
                            <th class="py-3 px-4">Số bài tập</th>
                            <th class="py-3 px-4">Hiển thị (App)</th>
                            <th class="py-3 px-4 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-gray-50/60 transition align-middle">
                                <td class="py-4 px-4 font-bold text-gray-400 text-xs">
                                    #{{ $category->sort_order }}
                                </td>
                                <td class="py-4 px-4">
                                    <div class="font-bold text-gray-900 flex items-center gap-2">
                                        @if($category->icon_url)
                                            <i class="{{ $category->icon_url }} text-[#2d4a3e] text-xs"></i>
                                        @endif
                                        {{ $category->name }}
                                    </div>
                                    @if ($category->description)
                                        <div class="text-xs text-gray-400 mt-0.5 max-w-xs truncate">{{ $category->description }}
                                        </div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-gray-500 font-mono text-xs">
                                    <span class="bg-gray-100 px-2 py-1 rounded-lg">{{ $category->slug }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="font-bold text-gray-800">{{ $category->exercises_count }}</span>
                                    <span class="text-xs text-gray-400">bài</span>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.categories.toggle-active', $category) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1 rounded-full text-xs font-semibold transition {{ $category->is_active ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-gray-100 text-gray-500 hover:bg-gray-200' }}">
                                            {{ $category->is_active ? '● Active' : '○ Inactive' }}
                                        </button>
                                    </form>
                                </td>
                                <td class="py-4 px-4 whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.categories.edit', $category) }}"
                                            class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 hover:bg-amber-100 flex items-center justify-center transition text-xs"
                                            title="Sửa">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                            onsubmit="return confirm('Xóa danh mục này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition text-xs"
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
                                    Chưa có danh mục nào được tạo.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($categories->hasPages())
                <div class="mt-6 pt-4 border-t border-gray-100">
                    {{ $categories->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection