<?php

namespace App\Http\Actions\User;

use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DeleteUserAction
{
    public function execute(int $id): void
    {
        $user = User::findOrFail($id);
        $user->delete();
    }
}
