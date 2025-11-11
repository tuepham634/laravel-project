<?php

namespace App\Http\Actions\User;

use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Log;


class UpdateUserAction
{
    public function execute(array $data, int $id): User
    {
        $user = User::findOrFail($id);

        foreach (['name', 'email', 'password', 'phone', 'gender', 'hometown', 'role'] as $field) {
            if (isset($data[$field])) {
                $user->{$field} = $field === 'password' ? bcrypt($data[$field]) : $data[$field];
            }
        }

        // Xử lý avatar
        if (isset($data['avatar'])) {
            $uploadedFileUrl = CloudinaryService::uploadFile($data['avatar']->getRealPath());
            if ($uploadedFileUrl) {
                $user->avatar = $uploadedFileUrl;
                Log::info('Upload avatar thành công: ' . $uploadedFileUrl);
            } else {
                Log::warning('Upload avatar thất bại');
            }
        }

        $user->save();

        return $user;
    }
}
