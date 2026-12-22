<?php

namespace App\Http\Requests\Api\Feedback;

use App\Http\Requests\Api\BaseApiRequest;

class StoreFeedbackRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'user_id' => ['sometimes', 'integer', 'exists:users,id'],
            'type' => ['required', 'string', 'in:question,exercise_request,bug_report,general,other,suggestion'],
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.integer' => 'ID người dùng phải là số nguyên.',
            'user_id.exists' => 'Không tìm thấy người dùng yêu cầu.',
            'type.required' => 'Vui lòng chọn loại phản hồi.',
            'type.in' => 'Loại phản hồi không hợp lệ.',
            'title.required' => 'Vui lòng nhập tiêu đề.',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự.',
            'content.required' => 'Vui lòng nhập nội dung chi tiết.',
            'content.string' => 'Nội dung phải là chuỗi ký tự.',
            'content.max' => 'Nội dung không được vượt quá 10000 ký tự.',
        ];
    }
}
