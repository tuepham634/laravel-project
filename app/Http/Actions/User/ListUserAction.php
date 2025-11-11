<?php

namespace App\Http\Actions\User;

use App\Models\User;
use App\Http\Requests\User\ListUserRequest;

class ListUserAction
{
    public function execute(ListUserRequest $request)
    {
        $query = User::query();

        // Loại admin
        $query->where('role', '!=', 'admin');

        // Tìm kiếm
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Lọc theo role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Sắp xếp
        $query->orderBy('created_at', 'desc');

        // Phân trang
        $perPage = $request->input('per_page', 3);
        $users = $query->paginate($perPage);

        return [
            'status' => 'success',
            'data' => [
                'data' => $users->items(),
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'next_page_url' => $users->nextPageUrl(),
                'prev_page_url' => $users->previousPageUrl(),
            ]
        ];
    }
}
