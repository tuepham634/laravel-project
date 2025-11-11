<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class ListUserRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'search' => 'nullable|string|max:255',
            'role' => 'nullable|string|in:admin,user,product_manager,student_manager,order_maganer', 
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }
}
