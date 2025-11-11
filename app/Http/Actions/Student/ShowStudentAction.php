<?php

namespace App\Http\Actions\Student;

use App\Models\Student;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ShowStudentAction
{
    public function execute(int $id)
    {
        try {
            $student = Student::findOrFail($id);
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
        }
    }
}
