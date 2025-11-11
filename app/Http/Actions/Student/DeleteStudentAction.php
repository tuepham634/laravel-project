<?php

namespace App\Http\Actions\Student;

use App\Models\Student;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Exception;

class DeleteStudentAction
{
    public function execute(int $id)
    {
        try {
            $student = Student::findOrFail($id);

            // Nếu muốn xóa avatar trên Cloudinary, thêm ở đây
            // CloudinaryService::deleteFile($student->avatar);

            $student->delete();

            return [
                'status' => 'success',
                'message' => 'Xóa sinh viên thành công',
            ];

        } catch (ModelNotFoundException $e) {
            return [
                'status' => 'error',
                'message' => 'Sinh viên không tồn tại',
                'code' => 404,
            ];
        } catch (Exception $e) {
            Log::error('Lỗi xóa sinh viên: ' . $e->getMessage());
            return [
                'status' => 'error',
                'message' => $e->getMessage() ?: 'Có lỗi xảy ra',
                'code' => 500,
            ];
        }
    }
}
