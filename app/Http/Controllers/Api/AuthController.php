<?php

namespace App\Http\Controllers\Api;

use App\Http\Actions\Auth\ChangePasswordAction;
use App\Http\Actions\Auth\CheckAuthAction;
use App\Http\Actions\Auth\LoginAction;
use App\Http\Actions\Auth\LogoutAction;
use App\Http\Actions\Auth\ProfileAction;
use App\Http\Actions\Auth\RefreshAction;
use App\Http\Actions\Auth\RegisterAction;
use App\Http\Actions\Auth\UpdateProfileAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use Illuminate\Http\Request;

use Exception;


class AuthController extends Controller
{
    public function register(RegisterRequest $request, RegisterAction $action)
    {
        try {
            $result = $action->execute($request->validated());

            return response()->json([
                'code' => 'success',
                'message' => 'Đăng ký thành công',
                'user' => $result['user'],
                'access_token' => $result['token'],
            ]);
        } catch (Exception $e) {
            return response()->json([
                'code' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function login(LoginRequest $request, LoginAction $action)
    {
        try {
            $result = $action->execute($request->validated());

            return response()->json([
                'code' => 'success',
                'access_token' => $result['token'],
                'user' => $result['user'],
            ])->cookie($result['cookie']);
        } catch (Exception $e) {
            $status = $e->getCode() ?: 500;
            return response()->json([
                'code' => 'error',
                'message' => $e->getMessage()
            ], $status);
        }
    }


    public function profile(ProfileAction $action)
    {
        try {
            $userData = $action->execute();

            return response()->json([
                'status' => 'success',
                'user' => $userData
            ]);
        } catch (Exception $e) {
            $status = $e->getCode() ?: 500;
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], $status);
        }
    }


    public function logout(Request $request, LogoutAction $action)
    {
        try {
            $token = $request->cookie('access_token');
            $cookie = $action->execute($token);

            return response()->json([
                'code' => 'success',
                'message' => 'Đăng xuất'
            ])->withCookie($cookie);
        } catch (Exception $e) {
            $status = $e->getCode() ?: 500;
            return response()->json([
                'code' => 'error',
                'message' => $e->getMessage()
            ], $status);
        }
    }

    public function refresh(RefreshAction $action)
    {
        try {
            $token = $action->execute();

            return response()->json([
                'code' => 'success',
                'access_token' => $token
            ]);
        } catch (Exception $e) {
            $status = $e->getCode() ?: 500;
            return response()->json([
                'code' => 'error',
                'message' => $e->getMessage()
            ], $status);
        }
    }

    public function checkAuth(Request $request, CheckAuthAction $action)
    {
        try {
            $userData = $action->execute($request->cookie('access_token'));

            return response()->json([
                'code' => 'success',
                'user' => $userData
            ]);
        } catch (Exception $e) {
            $status = $e->getCode() ?: 500;
            return response()->json([
                'code' => 'error',
                'message' => $e->getMessage()
            ], $status);
        }
    }

    public function updateProfile(UpdateProfileRequest $request, UpdateProfileAction $action)
    {
        try {
            $user = $action->execute($request->except('avatar'), $request->file('avatar'));

            return response()->json([
                'status' => 'success',
                'message' => 'Cập nhật profile thành công',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'avatar' => $user->avatar,
                    'phone' => $user->phone,
                    'gender' => $user->gender,
                    'hometown' => $user->hometown,
                    'created_at' => $user->created_at,
                ]
            ], 200);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function changePassword(ChangePasswordRequest $request, ChangePasswordAction $action)
    {
        try {
            $action->execute($request->validated());

            return response()->json([
                'status' => 'success',
                'message' => 'Đổi mật khẩu thành công.'
            ]);
        } catch (Exception $e) {
            $status = $e->getCode() ?: 500;

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], $status);
        }
    }

}
