<?php

namespace App\Http\Actions\Product;

use App\Models\Product;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdateProductAction
{
    public function execute(array $data, $id)
    {
        try {
            $product = Product::findOrFail($id);

            Log::info('--- Product trước khi update ---', $product->toArray());

            // Cập nhật từng field nếu có trong data
            foreach (['name', 'price', 'description', 'quantity'] as $field) {
                if (array_key_exists($field, $data)) {
                    $product->{$field} = $data[$field];
                }
            }

            // Upload ảnh mới nếu có
            if (isset($data['image']) && $data['image']->isValid()) {
                $file = $data['image'];
                Log::info('Nhận file update: ' . $file->getClientOriginalName());

                $uploadedFileUrl = CloudinaryService::uploadFile($file->getRealPath());

                if ($uploadedFileUrl) {
                    $product->image = $uploadedFileUrl;
                    Log::info('Upload ảnh mới thành công: ' . $uploadedFileUrl);
                } else {
                    Log::warning('Upload ảnh mới thất bại');
                }
            }

            $product->save();

            Log::info('--- Product sau khi update ---', $product->toArray());

            return $product;

        } catch (ModelNotFoundException $e) {
            throw $e;
        }
    }
}
