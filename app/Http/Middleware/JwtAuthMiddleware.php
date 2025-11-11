<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;

class JwtAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('[JwtAuthMiddleware] Middleware chạy.');

        // Bước 1: Lấy token từ cookie hoặc header Authorization
        $token = $request->cookie('access_token');

        // Nếu không có trong cookie, thử lấy từ header Authorization
        if (!$token && $request->hasHeader('Authorization')) {
            $authHeader = $request->header('Authorization'); // dạng "Bearer <token>"
            Log::info('Header Authorization nhận được: ' . $request->header('Authorization'));

            if (preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
                $token = $matches[1];
            }
        }

        Log::info('Token nhận được:', [$token]);

        if (!$token) {
            Log::warning('Không tìm thấy token.');
            return response()->json(['error' => 'Unauthorized - No token'], 401);
        }

        try {
            $user = JWTAuth::setToken($token)->authenticate();

            if (!$user) {
                Log::warning('Token hợp lệ nhưng không tìm thấy user.');
                return response()->json(['error' => 'Unauthorized - No user'], 401);
            }

            Log::info('Token hợp lệ, user:', [$user->id, $user->email ?? null]);
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            Log::error('Token hết hạn: ' . $e->getMessage());
            return response()->json(['error' => 'Token expired'], 401);
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            Log::error('Token không hợp lệ: ' . $e->getMessage());
            return response()->json(['error' => 'Token invalid'], 401);
        } catch (\Exception $e) {
            Log::error('Lỗi khác khi xác thực token: ' . $e->getMessage());
            return response()->json(['error' => 'Unauthorized - ' . $e->getMessage()], 401);
        }

        return $next($request);
    }
}
