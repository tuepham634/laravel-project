<?php

namespace App\Http\Actions\Order;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Exception;

class GetOrdersAction
{
    public function execute(array $filters, int $perPage = 5)
    {
        try {
            $query = Order::query();

            if (!empty($filters['search'])) {
                $search = $filters['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%");
                });
            }

            if (!empty($filters['payment'])) {
                $query->where('payment_method', $filters['payment']);
            }

            if (!empty($filters['status'])) {
                $query->where('status', $filters['status']);
            }

            $orders = $query->orderBy('created_at', 'desc')
                            ->paginate($perPage);

            return $orders;
        } catch (Exception $e) {
            Log::error('GetOrdersAction lỗi: ' . $e->getMessage());
            throw new Exception('Lỗi khi lấy danh sách đơn hàng');
        }
    }
}
