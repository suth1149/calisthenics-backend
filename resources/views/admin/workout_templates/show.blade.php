@extends('layouts.admin')

@section('title', 'Chi tiết Giáo án: ' . $workoutTemplate->title)

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <div class="flex items-center gap-2.5">
                <h2 class="text-xl font-bold text-gray-900 tracking-tight">{{ $workoutTemplate->title }}</h2>
                <span class="px-3 py-1 rounded-full text-xs font-semibold capitalize
                    {{ $workoutTemplate->difficulty === 'beginner' ? 'bg-emerald-50 text-emerald-700' : ($workoutTemplate->difficulty === 'intermediate' ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-600') }}">
                    {{ $workoutTemplate->difficulty }}
                </span>
            </div>
            <p class="text-xs text-gray-500 mt-1">
                Thời lượng dự kiến: <strong>{{ $workoutTemplate->estimated_minutes }} phút</strong> ·
                Tổng: <strong>{{ $workoutTemplate->templateExercises->count() }} bài tập</strong>
                @if ($workoutTemplate->description)
                    · {{ $workoutTemplate->description }}
                @endif
            </p>
        </div>

        <a href="{{ route('admin.workout-templates.index') }}"
           class="bg-white text-gray-700 hover:bg-gray-50 px-4 py-2.5 rounded-2xl text-xs font-semibold shadow-sm inline-flex items-center gap-1.5 transition">
            <i class="fa-solid fa-arrow-left"></i> Danh sách giáo án
        </a>
    </div>

    <!-- Danh sách bài tập trong giáo án (workout_template_exercise) -->
    <div class="bg-white rounded-3xl p-6 shadow-sm space-y-4">
        <div class="flex justify-between items-center border-b border-gray-100 pb-3">
            <h3 class="text-sm font-bold text-[#2d4a3e] uppercase tracking-wider">
                Danh sách bài tập trong giáo án
            </h3>
            <span class="text-xs text-gray-400">Chỉnh thông số từng bài và bấm Lưu</span>
        </div>

        @forelse ($workoutTemplate->templateExercises as $index => $item)
            <div class="bg-gray-50/80 border border-gray-200/80 rounded-2xl p-4 space-y-3">
                <div class="flex flex-wrap justify-between items-center gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="w-7 h-7 rounded-xl bg-[#2d4a3e] text-white text-xs font-bold flex items-center justify-center">
                            {{ $index + 1 }}
                        </span>
                        <div>
                            <div class="font-bold text-gray-900 text-sm">
                                {{ $item->exercise->name ?? 'Bài tập #' . $item->exercise_id }}
                            </div>
                            <div class="text-[11px] text-gray-400">
                                Danh mục: {{ $item->exercise->category->name ?? 'N/A' }}
                            </div>
                        </div>
                    </div>

                    <!-- Đổi thứ tự & Xóa bài -->
                    <div class="flex items-center gap-1.5">
                        <form method="POST" action="{{ route('admin.workout-template-exercises.move', $item) }}" class="inline-flex">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="direction" value="up">
                            <button type="submit" {{ $index === 0 ? 'disabled' : '' }}
                                    class="w-8 h-8 rounded-xl bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center text-xs transition"
                                    title="Chuyển lên">
                                <i class="fa-solid fa-arrow-up"></i>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.workout-template-exercises.move', $item) }}" class="inline-flex">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="direction" value="down">
                            <button type="submit" {{ $index === $workoutTemplate->templateExercises->count() - 1 ? 'disabled' : '' }}
                                    class="w-8 h-8 rounded-xl bg-white border border-gray-200 text-gray-600 hover:bg-gray-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center text-xs transition"
                                    title="Chuyển xuống">
                                <i class="fa-solid fa-arrow-down"></i>
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.workout-template-exercises.destroy', $item) }}"
                              onsubmit="return confirm('Xóa bài tập này khỏi giáo án?')" class="inline-flex">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-8 h-8 rounded-xl bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center text-xs transition"
                                    title="Xóa khỏi giáo án">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Form cập nhật thông số bài tập -->
                <form method="POST" action="{{ route('admin.workout-template-exercises.update', $item) }}"
                      class="grid grid-cols-2 sm:grid-cols-6 gap-2.5 items-end pt-1">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Sets (*)</label>
                        <input type="number" name="sets" value="{{ $item->sets }}" min="1" max="20" required
                               class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Reps</label>
                        <input type="number" name="reps" value="{{ $item->reps }}" min="1" max="500" placeholder="-"
                               class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Giữ (s)</label>
                        <input type="number" name="duration_sec" value="{{ $item->duration_sec }}" min="1" max="3600" placeholder="-"
                               class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Nghỉ (s) (*)</label>
                        <input type="number" name="rest_sec" value="{{ $item->rest_sec }}" min="0" max="600" required
                               class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-1">Ghi chú</label>
                        <input type="text" name="notes" value="{{ $item->notes }}" placeholder="Ghi chú..."
                               class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20">
                    </div>

                    <div>
                        <button type="submit"
                                class="w-full bg-[#2d4a3e] text-white px-3 py-2 rounded-xl text-xs font-semibold hover:bg-[#233b31] transition">
                            Lưu bài
                        </button>
                    </div>
                </form>
            </div>
        @empty
            <div class="py-10 text-center text-xs text-gray-400">
                Giáo án này chưa có bài tập nào. Hãy thêm bài tập ở form bên dưới.
            </div>
        @endforelse
    </div>

    <!-- Form thêm bài tập mới vào giáo án -->
    <div class="bg-white rounded-3xl p-6 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-[#2d4a3e] uppercase tracking-wider border-b border-gray-100 pb-3">
            Thêm bài tập vào giáo án
        </h3>

        <form method="POST" action="{{ route('admin.workout-templates.exercises.store', $workoutTemplate) }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Bài tập (*)</label>
                    <select name="exercise_id" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white">
                        <option value="">-- Chọn bài tập --</option>
                        @foreach ($availableExercises as $ex)
                            <option value="{{ $ex->id }}">{{ $ex->name }} ({{ $ex->category->name ?? 'N/A' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Sets (*)</label>
                    <input type="number" name="sets" value="3" min="1" max="20" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Reps</label>
                    <input type="number" name="reps" value="10" min="1" max="500"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Giữ (s)</label>
                    <input type="number" name="duration_sec" min="1" max="3600" placeholder="VD: 30"
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white">
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-gray-400 uppercase mb-1">Nghỉ (s) (*)</label>
                    <input type="number" name="rest_sec" value="60" min="0" max="600" required
                           class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-3.5 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                <input type="text" name="notes" placeholder="Ghi chú thêm cho bài tập (tùy chọn)..."
                       class="flex-1 bg-gray-50 border border-gray-200 rounded-2xl px-4 py-2.5 text-xs focus:outline-none focus:ring-2 focus:ring-[#2d4a3e]/20 focus:bg-white">
                <button type="submit"
                        class="bg-[#2d4a3e] text-white px-6 py-2.5 rounded-2xl text-xs font-semibold hover:bg-[#233b31] transition shadow-sm shrink-0">
                    + Thêm vào giáo án
                </button>
            </div>
        </form>
    </div>
</div>
@endsection