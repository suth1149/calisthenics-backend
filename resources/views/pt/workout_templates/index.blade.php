@extends('layouts.pt')

@section('title', 'Giáo án của tôi')

@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <h2 class="text-xl font-bold text-gray-900 tracking-tight">Giáo án của tôi</h2>
            <p class="text-xs text-gray-500 mt-0.5">Quản lý giáo án công khai và riêng tư cho học viên</p>
        </div>
        <a href="{{ route('pt.workout-templates.create') }}"
            class="bg-[#2d4a3e] text-white px-5 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm">
            + Tạo giáo án
        </a>
    </div>

    <div class="bg-white rounded-3xl p-6 shadow-sm">
        <div class="divide-y divide-gray-50">
            @forelse($templates as $template)
                <div class="py-4 first:pt-0 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="font-bold text-gray-900">{{ $template->title }}</div>
                        <div class="text-xs text-gray-500 mt-1">{{ ucfirst($template->level) }} • {{ $template->estimated_minutes }} phút</div>
                        <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold {{ $template->visibility === 'private' ? 'bg-purple-50 text-purple-700' : 'bg-emerald-50 text-emerald-700' }}">
                            {{ $template->visibility === 'private' ? 'Riêng tư' : 'Công khai' }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('pt.workout-templates.show', $template) }}"
                            class="px-4 py-2 rounded-xl bg-gray-100 text-gray-700 text-xs font-semibold hover:bg-gray-200">
                            Sửa / Bài tập
                        </a>
                        <form method="POST" action="{{ route('pt.workout-templates.destroy', $template) }}"
                            onsubmit="return confirm('Bạn có chắc muốn xóa giáo án này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-4 py-2 rounded-xl bg-red-50 text-red-700 text-xs font-semibold hover:bg-red-100">
                                Xóa
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-gray-400 text-xs">Chưa có giáo án nào. Hãy tạo giáo án đầu tiên.</div>
            @endforelse
        </div>
        @if($templates->hasPages())
            <div class="mt-6 pt-4 border-t border-gray-100">{{ $templates->links() }}</div>
        @endif
    </div>
</div>
@endsection
