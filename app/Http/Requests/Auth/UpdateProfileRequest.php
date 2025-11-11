<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Tymon\JWTAuth\Facades\JWTAuth;

class UpdateProfileRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $user = JWTAuth::user();

        return [
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $user->id,
            'avatar' => 'nullable|file|mimes:jpg,jpeg,png',
            'phone' => 'nullable|string|max:20',
            'gender' => 'nullable|in:Nam,Nữ,Khác',
            'hometown' => 'nullable|string|max:255',
        ];
    }
}
