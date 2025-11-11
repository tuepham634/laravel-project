<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Cho phép mọi người dùng gọi API
    }

    public function rules()
    {
        return [
            'name' => 'required|string',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'image' => 'nullable|file|mimes:jpg,jpeg,png',
        ];
    }
}
