<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize()
    {
        // Có thể kiểm tra quyền ở đây nếu cần, VD: return $this->user()->can('update', Product::class);
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'sometimes|string',
            'price' => 'sometimes|numeric',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer',
            'image' => 'nullable|file|mimes:jpg,jpeg,png',
        ];
    }
}
