<?php

namespace App\Http\Actions\Auth;

use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;
use Illuminate\Support\Facades\Log;

class RegisterAction
{
    public function execute(array $data): array
    {
        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'role' => $data['role'] ?? 'user',
                'avatar' => $data['avatar'] ?? null,
                'phone' => $data['phone'] ?? null,
                'gender' => $data['gender'] ?? null,
                'hometown' => $data['hometown'] ?? null,
            ]);

            $token = JWTAuth::fromUser($user);

            Log::info('Người dùng mới đã được tạo', ['user_id' => $user->id, 'email' => $user->email]);

            return [
                'user' => $user,
                'token' => $token,
            ];
        } catch (Exception $e) {
            Log::error('RegisterAction lỗi: ' . $e->getMessage(), [
                'data' => $data,
                'trace' => $e->getTraceAsString()
            ]);
            throw new Exception($e->getMessage());
        }
    }
}
