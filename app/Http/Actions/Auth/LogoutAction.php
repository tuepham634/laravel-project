<?php

namespace App\Http\Actions\Auth;

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Exception;

class LogoutAction
{
    public function execute(?string $token)
    {
        try {
            if (!$token) {
                throw new Exception('Token not found', 401);
            }

            Log::info('Logout token: ' . $token);

            JWTAuth::setToken($token)->invalidate();

            // Xóa cookie
            $cookie = Cookie::forget('access_token');

            return $cookie;
        } catch (Exception $e) {
            Log::error('LogoutAction lỗi: ' . $e->getMessage());
            throw $e;
        }
    }
}
