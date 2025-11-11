<?php

namespace App\Http\Actions\Order;

use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class CreateOrderAction
{
    public function execute(array $data)
    {
        try {
            DB::beginTransaction();

            $total = 0;

            // Kiểm tra tồn kho và tính tổng tiền
            foreach ($data['items'] as $item) {
                $product = Product::find($item['productId']);

                if (!$product) {
                    throw new Exception("Sản phẩm không tồn tại");
                }

                if ($product->quantity < $item['quantity']) {
                    throw new Exception("Sản phẩm {$product->name} không đủ số lượng");
                }

                $total += $product->price * $item['quantity'];
            }

            // Tạo đơn hàng
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'order_date' => now(),
                'delivery_date' => now()->addDays(3),
                'status' => 'processing',
                'payment_method' => $data['payment_method'],
                'total' => $total,
            ]);

            // Tạo chi tiết đơn hàng và trừ tồn kho
            foreach ($data['items'] as $item) {
                $product = Product::find($item['productId']);

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                ]);

                // Trừ tồn kho
                $product->quantity -= $item['quantity'];
                $product->save();
            }

            DB::commit();

            return $order;

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('CreateOrderAction lỗi: ' . $e->getMessage());
            throw $e;
        }
    }
}
