<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'avatar' => 'nullable|file|mimes:jpg,jpeg,png,svg|max:2048',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:Nam,Nữ,Khác',
            'hometown' => 'nullable|string|max:255',
            'role' => 'nullable|in:admin,user,product_manager,order_manager,student_manager',
        ];
    }

    public function messages()
    {
        return [
            'email.unique' => 'Email đã tồn tại',
            'avatar.mimes' => 'Ảnh chỉ được phép có định dạng jpg, jpeg, png, svg',
            'password.min' => 'Mật khẩu tối thiểu 6 ký tự',
        ];
    }
}
