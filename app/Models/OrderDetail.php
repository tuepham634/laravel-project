<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderDetail extends Model
{   
    
     protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    // Liên kết đến đơn hàng
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Liên kết đến sản phẩm
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
