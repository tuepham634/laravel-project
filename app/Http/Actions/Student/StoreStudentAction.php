<?php

namespace App\Http\Actions\Student;

use App\Models\Student;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Student\StoreStudentRequest;
use Exception;

class StoreStudentAction
{
    public function execute(StoreStudentRequest $request)
    {
        try {
            // Upload avatar nếu có
            $uploadedFileUrl = null;
            if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
                $file = $request->file('avatar');
                $uploadedFileUrl = CloudinaryService::uploadFile($file->getRealPath());
            }

            // Tạo student
            $student = Student::create([
                'full_name' => $request->full_name,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'email' => $request->email,
                'phone' => $request->phone,
                'class' => $request->class,
                'avatar' => $uploadedFileUrl,
            ]);

            return [
                'status' => 'success',
                'data' => $student
            ];

        } catch (Exception $e) {
            Log::error('Lỗi tạo student: ' . $e->getMessage());
            throw $e;
        }
    }
}
