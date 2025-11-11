<?php

namespace App\Http\Actions\Product;

use App\Models\Product;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Exception;

class StoreProductAction
{
    public function execute(Request $request)
    {
        try {
            $uploadedFileUrl = null;

            // Nếu FE gửi file ảnh
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $file = $request->file('image');
                Log::info('Đã nhận file từ FE: ' . $file->getClientOriginalName());

                $uploadedFileUrl = CloudinaryService::uploadFile($file->getRealPath());

                if ($uploadedFileUrl) {
                    Log::info('Upload lên Cloudinary thành công: ' . $uploadedFileUrl);
                } else {
                    Log::warning('Upload lên Cloudinary thất bại.');
                }
            } else {
                Log::warning('FE không gửi file hoặc file không hợp lệ (image = null)');
            }

            // Tạo product mới trong DB
            $product = Product::create([
                'name' => $request->name,
                'price' => $request->price,
                'description' => $request->description,
                'quantity' => $request->quantity,
                'image' => $uploadedFileUrl,
            ]);

            return $product;

        } catch (Exception $e) {
            Log::error('Lỗi tạo sản phẩm: ' . $e->getMessage());
            throw new Exception('Có lỗi xảy ra, xem log để biết chi tiết');
        }
    }
}
