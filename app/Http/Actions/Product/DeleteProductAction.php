<?php

namespace App\Http\Actions\Product;

use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeleteProductAction
{
    public function execute($id)
    {
        try {
            $product = Product::findOrFail($id);

            Log::info('Xóa sản phẩm: ' . $product->id . ' - ' . $product->name);

            $product->delete();

            return true;

        } catch (ModelNotFoundException $e) {
            throw $e;
        } catch (\Exception $e) {
            Log::error('Lỗi khi xóa sản phẩm ID ' . $id . ': ' . $e->getMessage());
            throw $e;
        }
    }
}
