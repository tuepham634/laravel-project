<?php

namespace App\Http\Actions\User;

use App\Models\User;
use App\Services\CloudinaryService;
use Illuminate\Support\Facades\Log;
use App\Http\Requests\User\StoreUserRequest;


class StoreUserAction
{
    public function execute(StoreUserRequest $request)
    {
        $uploadedFileUrl = null;

        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            $file = $request->file('avatar');
            Log::info('Đã nhận file từ FE: ' . $file->getClientOriginalName());

            $uploadedFileUrl = CloudinaryService::uploadFile($file->getRealPath());

            if ($uploadedFileUrl) {
                Log::info('Upload lên Cloudinary thành công: ' . $uploadedFileUrl);
            } else {
                Log::warning('Upload lên Cloudinary thất bại.');
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role ?? 'user',
            'avatar' => $uploadedFileUrl,
            'phone' => $request->phone ?? null,
            'gender' => $request->gender ?? null,
            'hometown' => $request->hometown ?? null,
        ]);

        return $user;
    }
}
