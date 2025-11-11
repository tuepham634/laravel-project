<?php

namespace App\Http\Actions\Auth;

use Tymon\JWTAuth\Facades\JWTAuth;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Log;
use Exception;

class UpdateProfileAction
{
    public function execute(array $data, $file = null)
    {
        try {
            $user = JWTAuth::user();

            // --- Cập nhật từng trường ---
            foreach (['name', 'email', 'phone', 'gender', 'hometown'] as $field) {
                if (isset($data[$field])) {
                    $user->{$field} = $data[$field];
                }
            }

            // --- Upload avatar nếu có ---
            if ($file && $file->isValid()) {
                Log::info('Nhận file avatar update: ' . $file->getClientOriginalName());

                $uploadedFileUrl = CloudinaryService::uploadFile($file->getRealPath());

                if ($uploadedFileUrl) {
                    $user->avatar = $uploadedFileUrl;
                    Log::info('Upload avatar mới thành công: ' . $uploadedFileUrl);
                } else {
                    Log::warning('Upload avatar thất bại');
                }
            }

            $user->save();

            Log::info('--- User sau khi update ---');
            Log::info($user->toArray());

            return $user;
        } catch (Exception $e) {
            Log::error('UpdateProfileAction lỗi: ' . $e->getMessage());
            throw new Exception('Lỗi cập nhật profile: ' . $e->getMessage());
        }
    }
}
