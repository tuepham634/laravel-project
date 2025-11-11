<?php

namespace App\Http\Actions\Student;

use App\Models\Student;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Http\Requests\Student\UpdateStudentRequest;
use Exception;

class UpdateStudentAction
{
    public function execute(UpdateStudentRequest $request, int $id)
    {
        try {
            $student = Student::findOrFail($id);

            // Cập nhật các field nếu có
            foreach (['full_name','dob','gender','email','phone','class'] as $field) {
                if ($request->has($field)) {
                    $student->$field = $request->$field;
                }
            }

            // Xử lý avatar
            if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
                $file = $request->file('avatar');
                Log::info('Đã nhận file từ FE: ' . $file->getClientOriginalName());

                $uploadedFileUrl = CloudinaryService::uploadFile($file->getRealPath());
                if ($uploadedFileUrl) {
                    $student->avatar = $uploadedFileUrl;
                    Log::info('Upload ảnh mới thành công: ' . $uploadedFileUrl);
                } else {
                    Log::warning('Upload ảnh mới thất bại');
                }
            }

            $student->save();

            return [
                'status' => 'success',
                'data' => $student,
            ];

        } catch (ModelNotFoundException $e) {
            return [
                'status' => 'error',
                'message' => 'Sinh viên không tồn tại',
                'code' => 404,
            ];
        } catch (Exception $e) {
            Log::error('Lỗi cập nhật sinh viên: ' . $e->getMessage());
            throw $e;
        }
    }
}
