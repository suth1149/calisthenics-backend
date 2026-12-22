@extends('layouts.pt')

@section('title', 'Tạo giáo án')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div><h2 class="text-xl font-bold text-gray-900">Tạo giáo án mới</h2><p class="text-xs text-gray-500 mt-0.5">Thiết lập thông tin, chế độ hiển thị và bài tập</p></div>
        <a href="{{ route('pt.workout-templates.index') }}" class="text-xs font-semibold text-gray-600 hover:text-[#2d4a3e]">← Quay lại</a>
    </div>

    <form method="POST" action="{{ route('pt.workout-templates.store') }}" class="bg-white rounded-3xl p-6 shadow-sm space-y-5">
        @csrf
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Tên giáo án *</label>
                <input name="title" value="{{ old('title') }}" required class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Mục tiêu</label>
                <input name="goal" value="{{ old('goal') }}" class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
            </div>
        </div>
        <textarea name="description" rows="3" placeholder="Mô tả giáo án"
            class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">{{ old('description') }}</textarea>
        <div class="grid md:grid-cols-3 gap-4">
            <select name="level" class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
                <option value="beginner">Beginner</option>
                <option value="intermediate">Intermediate</option>
                <option value="advanced">Advanced</option>
            </select>
            <input name="estimated_minutes" type="number" min="1" value="{{ old('estimated_minutes',30) }}" class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm" placeholder="Thời lượng (phút)">
            <select name="visibility" id="visibility" onchange="toggleAssigned(this.value)"
                class="bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm">
                <option value="public" @selected(old('visibility','public')==='public')>Công khai</option>
                <option value="private" @selected(old('visibility')==='private')>Riêng tư</option>
            </select>
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-700"><input type="checkbox" name="is_active" value="1" checked> Đang hiển thị</label>

        <div id="assigned" class="{{ old('visibility') === 'private' ? '' : 'hidden' }} border border-gray-100 bg-gray-50 rounded-2xl p-4">
            <p class="font-bold text-sm text-gray-900 mb-2">Học viên được gán</p>
            @if($students->isEmpty())
                <div class="bg-amber-50 text-amber-700 rounded-xl px-4 py-3 text-sm">
                    Bạn chưa có học viên nào đăng ký đồng hành để gán giáo án riêng tư.
                </div>
            @else
                <p class="text-xs text-emerald-700 mb-3">Chỉ hiển thị học viên đang đăng ký đồng hành với bạn.</p>
                <div class="grid md:grid-cols-2 gap-2">
                    @foreach($students as $student)
                        <label class="flex items-center gap-2 bg-white border border-gray-100 rounded-xl px-3 py-2 text-sm">
                            <input type="checkbox" name="assigned_users[]" value="{{ $student->id }}" @checked(in_array($student->id, old('assigned_users', [])))>
                            {{ $student->name }} <span class="text-xs text-gray-400">{{ $student->email }}</span>
                        </label>
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <div class="flex justify-between items-center mb-3">
                <h3 class="text-sm font-bold text-gray-900">Bài tập trong giáo án</h3>
                <button type="button" onclick="addRow()" class="px-4 py-2 rounded-xl bg-gray-100 text-xs font-semibold">+ Thêm bài tập</button>
            </div>
            <div id="exerciseRows" class="space-y-3"></div>
        </div>
        <button type="submit" class="w-full bg-[#2d4a3e] text-white py-3.5 rounded-2xl text-sm font-semibold hover:bg-[#233b31]">Tạo giáo án</button>
    </form>
</div>
<script>
const exercises=@json($exercises);
function toggleAssigned(value){document.getElementById('assigned').classList.toggle('hidden', value !== 'private')}
function addRow(){
 const i=document.querySelectorAll('.exercise-row').length;
 const row=document.createElement('div');
 row.className='exercise-row grid md:grid-cols-6 gap-2';
 row.innerHTML='<select name="exercises['+i+'][exercise_id]" class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm md:col-span-2" required>'+exercises.map(e=>'<option value="'+e.id+'">'+e.name+'</option>').join('')+'</select><input name="exercises['+i+'][sets]" type="number" min="1" value="3" class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm" placeholder="Sets"><input name="exercises['+i+'][reps]" type="number" min="1" class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm" placeholder="Reps"><input name="exercises['+i+'][duration_sec]" type="number" min="1" class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm" placeholder="Giây"><input name="exercises['+i+'][rest_sec]" type="number" min="0" value="60" required class="bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm" placeholder="Nghỉ">';
 document.getElementById('exerciseRows').appendChild(row);
}
addRow();
toggleAssigned(document.getElementById('visibility').value);
</script>
@endsection
