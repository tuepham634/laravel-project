<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class OrderListRequest extends FormRequest
{
    public function authorize()
    {
        return true; // hoặc check quyền user
    }

    public function rules()
    {
        return [
            'search' => 'nullable|string',
            'payment' => 'nullable|string',
            'status' => 'nullable|string',
            'page' => 'nullable|integer|min:1',
        ];
    }
}
