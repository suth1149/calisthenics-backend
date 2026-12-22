<?php

namespace App\Http\Requests\Api\Workout;

use App\Http\Requests\Api\BaseApiRequest;

class StoreWorkoutLogRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'workout_template_id' => ['nullable', 'integer', 'exists:workout_templates,id'],
            'sets_data' => ['required', 'array', 'min:1'],
            'sets_data.*.exercise_id' => ['required', 'integer', 'exists:exercises,id'],
            'sets_data.*.exercise_name' => ['nullable', 'string', 'max:255'],
            'sets_data.*.sets' => ['required', 'array', 'min:1'],
            'sets_data.*.sets.*.set_number' => ['required', 'integer', 'min:1'],
            'sets_data.*.sets.*.reps' => ['required', 'integer', 'min:0'],
            'sets_data.*.sets.*.weight' => ['nullable', 'numeric', 'min:0'],
            'total_reps' => ['nullable', 'integer', 'min:0'],
            'total_duration_sec' => ['nullable', 'integer', 'min:0'],
            'max_weight' => ['nullable', 'numeric', 'min:0'],
            'logged_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Thiếu thông tin người dùng.',
            'user_id.integer' => 'ID người dùng phải là số nguyên.',
            'user_id.exists' => 'Không tìm thấy người dùng yêu cầu.',
            'exercise_id.required' => 'Vui lòng chọn bài tập.',
            'exercise_id.integer' => 'ID bài tập phải là số nguyên.',
            'exercise_id.exists' => 'Bài tập không tồn tại.',
            'workout_template_id.integer' => 'ID giáo án phải là số nguyên.',
            'workout_template_id.exists' => 'Giáo án không tồn tại.',
            'sets_data.required' => 'Vui lòng gửi dữ liệu các hiệp tập.',
            'sets_data.array' => 'Dữ liệu các hiệp tập không hợp lệ.',
            'sets_data.min' => 'Buổi tập phải có ít nhất một bài tập.',
            'sets_data.*.exercise_id.required' => 'Thiếu ID bài tập trong dữ liệu buổi tập.',
            'sets_data.*.exercise_id.exists' => 'Có bài tập trong buổi tập không tồn tại.',
            'sets_data.*.sets.required' => 'Vui lòng gửi dữ liệu các hiệp của bài tập.',
            'sets_data.*.sets.min' => 'Bài tập phải có ít nhất một hiệp.',
            'sets_data.*.sets.*.set_number.required' => 'Thiếu số thứ tự hiệp tập.',
            'sets_data.*.sets.*.set_number.min' => 'Số thứ tự hiệp tập phải lớn hơn hoặc bằng 1.',
            'sets_data.*.sets.*.reps.required' => 'Vui lòng nhập số lần tập của hiệp.',
            'sets_data.*.sets.*.reps.integer' => 'Số lần tập phải là số nguyên.',
            'sets_data.*.sets.*.reps.min' => 'Số lần tập không được âm.',
            'sets_data.*.sets.*.weight.min' => 'Cân nặng không được âm.',
            'total_reps.integer' => 'Tổng số lần tập phải là số nguyên.',
            'total_reps.min' => 'Tổng số lần tập không được âm.',
            'total_duration_sec.integer' => 'Thời gian tập phải là số nguyên.',
            'total_duration_sec.min' => 'Thời gian tập không được âm.',
            'max_weight.numeric' => 'Cân nặng tối đa phải là số.',
            'max_weight.min' => 'Cân nặng tối đa không được âm.',
            'logged_at.date' => 'Thời gian lưu nhật ký không hợp lệ.',
        ];
    }
}
