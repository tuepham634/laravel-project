<?php

namespace App\Http\Actions\Product;

use App\Models\Product;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowProductAction
{
    /**
     * Lấy thông tin sản phẩm theo ID
     *
     * @param int $id
     * @return Product
     * @throws ModelNotFoundException
     */
    public function execute(int $id): Product
    {
        return Product::findOrFail($id);
    }
}
