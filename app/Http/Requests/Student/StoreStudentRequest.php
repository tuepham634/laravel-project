<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'full_name' => 'required|string|max:255',
            'dob' => 'required|string',
            'gender' => 'required|string',
            'email' => 'required|email|unique:students,email',
            'phone' => 'required|string',
            'class' => 'required|string',
            'avatar' => 'nullable|file|mimes:jpg,jpeg,png,svg|max:2048',
        ];
    }

    public function messages()
    {
        return [
            'full_name.required' => 'Họ tên là bắt buộc',
            'dob.required' => 'Ngày sinh là bắt buộc',
            'gender.required' => 'Giới tính là bắt buộc',
            'email.required' => 'Email là bắt buộc',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email đã tồn tại trong hệ thống',
            'phone.required' => 'Số điện thoại là bắt buộc',
            'class.required' => 'Lớp học là bắt buộc',
            'avatar.mimes' => 'Ảnh chỉ được phép có định dạng jpg, jpeg, png, svg',
        ];
    }
}
