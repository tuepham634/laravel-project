<?php

namespace App\Http\Actions\Auth;

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Cookie;
use Exception;
use Illuminate\Support\Facades\Log;

class LoginAction
{
    public function execute(array $credentials): array
    {
        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                throw new Exception('Invalid credentials', 401);
            }

            $user = JWTAuth::user();

            // Tạo cookie token
            $cookie = cookie(
                'access_token', // tên cookie
                $token,         // giá trị token
                60 * 24,        // thời gian sống (phút), 1 ngày
                '/',            // path
                'localhost',    // domain, chỉnh nếu cần
                false,          // secure
                true,           // httpOnly
                false,          // raw
                'lax'           // sameSite
            );

            return [
                'user' => $user,
                'token' => $token,
                'cookie' => $cookie,
            ];
        } catch (Exception $e) {
            Log::error('LoginAction lỗi: ' . $e->getMessage(), [
                'credentials' => $credentials,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}
