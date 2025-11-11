<?php

namespace App\Http\Actions\Auth;

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Exception;

class ChangePasswordAction
{
    public function execute(array $data)
    {
        try {
            $user = JWTAuth::user();

            Log::info('Dữ liệu FE gửi lên đổi mật khẩu:', $data);

            if (!Hash::check($data['current_password'], $user->password)) {
                throw new Exception('Mật khẩu hiện tại không đúng.', 400);
            }

            $user->password = Hash::make($data['new_password']);
            $user->save();

            return true;
        } catch (Exception $e) {
            Log::error('ChangePasswordAction lỗi: ' . $e->getMessage());
            throw $e;
        }
    }
}
