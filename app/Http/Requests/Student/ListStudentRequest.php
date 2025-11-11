<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class ListStudentRequest extends FormRequest
{
    public function authorize()
    {
        
        return true;
    }

    public function rules()
    {
        return [
            'search' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female,other',
            'page'   => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }

    public function messages()
    {
        return [
            'gender.in' => 'Giới tính không hợp lệ (chỉ chấp nhận Nam, Nữ, Khác).',
            'per_page.max' => 'Số lượng tối đa mỗi trang là 100.',
        ];
    }
}
