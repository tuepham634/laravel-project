<?php

namespace App\Http\Controllers\Api;

use App\Http\Actions\Order\CreateOrderAction;
use App\Http\Actions\Order\DeleteOrderAction;
use App\Http\Actions\Order\GetOrdersAction;
use App\Http\Actions\Order\ShowOrderAction;
use App\Http\Actions\Order\UpdateOrderAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Order\DeleteOrderRequest;
use App\Http\Requests\Order\OrderListRequest;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use Exception;

use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(OrderListRequest $request, GetOrdersAction $action)
    {
        try {
            $orders = $action->execute($request->validated());

            return response()->json([
                'status' => 'success',
                'data' => [
                    'data' => $orders->items(),
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'per_page' => $orders->perPage(),
                    'total' => $orders->total(),
                    'next_page_url' => $orders->nextPageUrl(),
                    'prev_page_url' => $orders->previousPageUrl(),
                ]
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
   

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreOrderRequest $request, CreateOrderAction $action)
    {
        try {
            $order = $action->execute($request->validated());
            // Log::info('Đơn hàng vừa tạo:', $order->toArray());
            return response()->json([
                'status' => 'success',
                'message' => 'Tạo đơn hàng thành công',
                'order' => $order,
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tạo đơn hàng thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Display the specified resource.
     */
    public function show($id, ShowOrderAction $action)
    {
        try {
            // Log::info("Chạy vào đây");
            $order = $action->execute((int)$id);


            return response()->json([
                'status' => 'success',
                'data' => $order
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateOrderRequest $request, $id, UpdateOrderAction $action)
    {
        try {
            
            $order = $action->execute($id, $request->validated());
             Log::info("Chạy vào đây 1");
            return response()->json([
                'status' => 'success',
                'message' => 'Cập nhật đơn hàng thành công',
                'order' => $order,
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Cập nhật thất bại: ' . $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(DeleteOrderRequest $request, $id, DeleteOrderAction $action)
    {
        try {
            Log::info("bản ghi cần xóa: ". $request);
            $action->execute((int)$id);

            return response()->json([
                'status' => 'success',
                'message' => 'Xóa đơn hàng thành công'
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
