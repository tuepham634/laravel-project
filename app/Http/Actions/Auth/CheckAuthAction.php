<?php

namespace App\Http\Actions\Auth;

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Exception;

class CheckAuthAction
{
    public function execute(?string $token): array
    {
        if (!$token) {
            throw new Exception('No token found', 401);
        }

        try {
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                throw new Exception('User not found', 401);
            }

            // Log thông tin user (tuỳ chọn)
            Log::info('Authenticated user:', $user->toArray());

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'avatar' => $user->avatar,
                'phone' => $user->phone,
                'gender' => $user->gender,
                'hometown' => $user->hometown,
                'created_at' => $user->created_at,
            ];
        } catch (Exception $e) {
            Log::error('CheckAuthAction lỗi: ' . $e->getMessage());
            // Nếu token hết hạn
            if (str_contains($e->getMessage(), 'expired')) {
                throw new Exception('Token expired', 401);
            }
            throw new Exception('Unauthorized', 401);
        }
    }
}
