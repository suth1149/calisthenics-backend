<?php

namespace App\Http\Requests\Api\Pt;

use App\Http\Requests\Api\BaseApiRequest;

class EnrollPtRequest extends BaseApiRequest
{
    public function rules(): array
    {
        return [
            'note' => ['nullable', 'string', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'note.string' => 'Ghi chú phải là chuỗi ký tự.',
            'note.max' => 'Ghi chú không được vượt quá 10000 ký tự.',
        ];
    }
}
