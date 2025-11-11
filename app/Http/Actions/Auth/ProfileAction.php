<?php

namespace App\Http\Actions\Auth;

use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;
use Illuminate\Support\Facades\Log;

class ProfileAction
{
    public function execute()
    {
        try {
            $user = JWTAuth::user();

            if (!$user) {
                throw new Exception('User not found', 404);
            }
            // Log::info('Thông tin user hiện tại:', $user->toArray());
            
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
            throw new Exception($e->getMessage(), $e->getCode() ?: 500);
        }
    }
}
