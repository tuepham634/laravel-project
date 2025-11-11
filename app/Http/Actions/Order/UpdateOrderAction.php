<?php

namespace App\Http\Actions\Order;

use App\Models\Order;
use Exception;

class UpdateOrderAction
{
    public function execute(int $id, array $data)
    {
        $order = Order::find($id);

        if (!$order) {
            throw new Exception("Không tìm thấy đơn hàng với ID: {$id}");
        }

        $order->update($data);

        return $order;
    }
}
