<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id');

        return [
            'full_name' => 'sometimes|required|string|max:255',
            'dob' => 'sometimes|required|string',
            'gender' => 'sometimes|required|string',
            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($id),
            ],
            'phone' => 'sometimes|required|string',
            'class' => 'sometimes|required|string',
            'avatar' => 'sometimes|nullable|file|mimes:jpg,jpeg,png,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'email.unique' => 'Email đã tồn tại trong hệ thống',
            'avatar.mimes' => 'Ảnh chỉ được phép có định dạng jpg, jpeg, png, svg',
        ];
    }
}
