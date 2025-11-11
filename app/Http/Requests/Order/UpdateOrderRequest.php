<?php

namespace App\Http\Requests\Order;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $validStatuses = ['processing', 'completed', 'cancelled'];

        return [
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'payment_method' => 'required|string|max:50',
            'order_date' => 'required|date',
            'delivery_date' => 'required|date',
            'status' => 'required|string|in:' . implode(',', $validStatuses),
            'total' => 'nullable|numeric|min:0',
        ];
    }
}
