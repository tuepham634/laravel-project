<?php

namespace App\Http\Controllers\Api;

use App\Http\Actions\User\DeleteUserAction;
use App\Http\Actions\User\ListUserAction;
use App\Http\Actions\User\ShowUserAction;
use App\Http\Actions\User\StoreUserAction;
use App\Http\Actions\User\UpdateUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\ListUserRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use App\Services\CloudinaryService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(ListUserRequest $request, ListUserAction $action)
    {
        $result = $action->execute($request);
        return response()->json($result, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreUserRequest $request, StoreUserAction $action)
    {
        try {
            $user = $action->execute($request);

            return response()->json([
                'status' => 'success',
                'message' => 'Đăng ký thành công',
                'data' => $user,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage() ?: 'Có lỗi xảy ra',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id, ShowUserAction $action)
    {
        try {
            $user = $action->execute($id);

            return response()->json([
                'status' => 'success',
                'user' => $user
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Người dùng không tồn tại',
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, $id, UpdateUserAction $action)
    {
        try {
            $user = $action->execute($request->validated(), (int)$id);

            return response()->json([
                'status' => 'success',
                'message' => 'Cập nhật thông tin người dùng thành công',
                'user' => $user
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Người dùng không tồn tại',
            ], 404);
        } catch (\Exception $e) {
            Log::error('Lỗi admin cập nhật user: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Lỗi hệ thống: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
public function destroy($id, DeleteUserAction $action)
{
    try {
        $action->execute((int)$id);

        return response()->json([
            'status' => 'success',
            'message' => 'Xóa người dùng thành công.'
        ]);
    } catch (ModelNotFoundException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Người dùng không tồn tại.'
        ], 404);
    } catch (\Exception $e) {
        Log::error('Lỗi xóa user: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Lỗi hệ thống: ' . $e->getMessage()
        ], 500);
    }
}
}
