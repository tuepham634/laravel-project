<?php

namespace App\Http\Actions\Order;

use App\Models\Order;
use Exception;

class ShowOrderAction
{
    public function execute(int $id)
    {
        $order = Order::with('items.product')->find($id);

        if (!$order) {
            throw new Exception("Đơn hàng không tồn tại");
        }

        return $order;
    }
}
