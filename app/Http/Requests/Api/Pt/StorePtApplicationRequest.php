<?php

namespace App\Http\Requests\Api\Pt;

use App\Http\Requests\Api\BaseApiRequest;

class StorePtApplicationRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'experience' => ['required', 'string', 'max:10000'],
            'goal' => ['required', 'string', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'experience.required' => 'Vui lòng nhập kinh nghiệm tập luyện hoặc chuyên môn.',
            'experience.string' => 'Kinh nghiệm phải là chuỗi ký tự.',
            'experience.max' => 'Kinh nghiệm không được vượt quá 10000 ký tự.',
            'goal.required' => 'Vui lòng nhập mục tiêu làm PT.',
            'goal.string' => 'Mục tiêu phải là chuỗi ký tự.',
            'goal.max' => 'Mục tiêu không được vượt quá 10000 ký tự.',
        ];
    }
}
