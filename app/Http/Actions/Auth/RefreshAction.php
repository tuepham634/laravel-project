<?php

namespace App\Http\Actions\Auth;

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Exception;

class RefreshAction
{
    public function execute(): string
    {
        try {
            $newToken = JWTAuth::refresh();

            Log::info('JWT token làm mới');

            return $newToken;
        } catch (Exception $e) {
            Log::error('RefreshAction lỗi: ' . $e->getMessage());
            throw new Exception('Không thể refresh token', 500);
        }
    }
}
