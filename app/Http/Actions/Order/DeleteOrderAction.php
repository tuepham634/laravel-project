<?php

namespace App\Http\Actions\Order;

use App\Models\Order;
use Exception;

class DeleteOrderAction
{
    public function execute(int $id)
    {
        $order = Order::find($id);

        if (!$order) {
            throw new Exception("Đơn hàng không tồn tại");
        }

        if (in_array($order->status, ['completed'])) {
            throw new Exception("Không thể xóa đơn hàng đã hoàn thành hoặc đã hủy");
        }

        $order->delete();

        return true;
    }

}