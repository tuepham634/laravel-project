<?php

namespace App\Http\Actions\Student;

use App\Models\Student;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\Student\ListStudentRequest;

class ListStudentAction
{
    public function execute(ListStudentRequest $request)
    {
        Log::info('Cookies received từ Student:', $request->cookies->all());
        Log::info('Access Token khi call api list student:', [
            'token' => $request->cookie('access_token')
        ]);

        $query = Student::query();

        // Lọc theo từ khóa
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('class', 'like', "%{$search}%");
            });
        }

        // Lọc theo giới tính
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Sắp xếp theo thời gian tạo mới nhất
        $query->orderBy('created_at', 'desc');

        // Phân trang
        $perPage = $request->input('per_page', 3);
        $students = $query->paginate($perPage);

        return [
            'data' => $students->items(),
            'current_page' => $students->currentPage(),
            'last_page' => $students->lastPage(),
            'per_page' => $students->perPage(),
            'total' => $students->total(),
            'next_page_url' => $students->nextPageUrl(),
            'prev_page_url' => $students->previousPageUrl(),
        ];
    }
}
