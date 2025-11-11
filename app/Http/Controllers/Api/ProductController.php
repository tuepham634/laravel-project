<?php

namespace App\Http\Controllers\Api;
use App\Http\Actions\Product\DeleteProductAction;
use App\Http\Actions\Product\ProductListAction;
use App\Http\Actions\Product\ShowProductAction;
use App\Http\Actions\Product\StoreProductAction;
use App\Http\Actions\Product\UpdateProductAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductListRequest;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{   
    public function index(ProductListRequest $request, ProductListAction $action)
    {
        $products = $action->execute($request);

        return response()->json([
            'status' => 'success',
            'data' => $products,
        ], 200);
    }
    public function store(StoreProductRequest $request, StoreProductAction $action)
        {
            try {
                $product = $action->execute($request);
                Log::info("dữ liệu thêm mới sản phẩm: ". $request);
                return response()->json([
                    'status' => 'success',
                    'message' => 'Thêm sản phẩm thành công',
                    'data' => $product
                ], 201);

            } catch (Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage()
                ], 500);
            }
        }
    // Xem chi tiết sản phẩm
    public function show(int $id, ShowProductAction $action)
    {   
        try {
            $product = $action->execute($id);

            return response()->json([
                'status' => 'success',
                'data' => $product
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sản phẩm không tồn tại',
            ], 404);
        }
    }
    public function update(UpdateProductRequest $request, $id, UpdateProductAction $action)
    {
        try {
            $validated = $request->validated();

            // Gộp file image vào mảng data (vì nó không có trong validated)
            $data = array_merge($validated, [
                'image' => $request->file('image'),
            ]);

            $product = $action->execute($data, $id);

            return response()->json([
                'status' => 'success',
                'message' => 'Cập nhật sản phẩm thành công',
                'data' => $product,
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sản phẩm không tồn tại',
            ], 404);
        }
    }
    // Xóa sản phẩm
    public function destroy($id, DeleteProductAction $action)
    {
        try {
            $action->execute($id);

            return response()->json([
                'status' => 'success',
                'message' => 'Xóa sản phẩm thành công',
            ], 200);

        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Sản phẩm không tồn tại',
            ], 404);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
