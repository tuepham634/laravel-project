<?php

namespace App\Http\Controllers\Api;

use App\Http\Actions\Student\DeleteStudentAction;
use App\Http\Actions\Student\ListStudentAction;
use App\Http\Actions\Student\ShowStudentAction;
use App\Http\Actions\Student\StoreStudentAction;
use App\Http\Actions\Student\UpdateStudentAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\ListStudentRequest;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Models\Student;
use App\Services\CloudinaryService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    public function index(ListStudentRequest $request, ListStudentAction $action)
    {
        $data = $action->execute($request);

        return response()->json([
            'status' => 'success',
            'data' => $data,
        ], 200);
    }


    public function store(StoreStudentRequest $request, StoreStudentAction $action)
    {
        try {
            $result = $action->execute($request);

            return response()->json([
                'status' => 'success',
                'message' => 'Tạo sinh viên thành công',
                'data' => $result['data'],
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Có lỗi xảy ra, xem log để biết chi tiết'
            ], 500);
        }
    }

     public function show($id, ShowStudentAction $action)
    {
        $result = $action->execute($id);

        $statusCode = $result['code'] ?? 200;

        return response()->json($result, $statusCode);
    }


    public function update(UpdateStudentRequest $request, $id, UpdateStudentAction $action)
    {
        try {
            $result = $action->execute($request, $id);

            if (isset($result['code']) && $result['code'] === 404) {
                return response()->json($result, 404);
            }

            return response()->json($result, 200);

        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Có lỗi xảy ra, xem log để biết chi tiết',
            ], 500);
        }
    }


    public function destroy($id, DeleteStudentAction $action)
    {
        $result = $action->execute($id);
        $statusCode = $result['code'] ?? 200;

        return response()->json($result, $statusCode);
    }
}
