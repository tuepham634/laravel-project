<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Chỉ admin mới được update user khác
        return $this->user()->role === 'admin';
    }

    public function rules(): array
    {
        $userId = $this->route('id'); // lấy ID user từ route
        return [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $userId,
            'password' => 'nullable|string|min:6',
            'role' => 'nullable|in:admin,user,product_manager,order_manager,student_manager',
            'avatar' => 'nullable|file|mimes:jpg,jpeg,png,svg',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:Nam,Nữ,Khác',
            'hometown' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email đã tồn tại',
        ];
    }
}
