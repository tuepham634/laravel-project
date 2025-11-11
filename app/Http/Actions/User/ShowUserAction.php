<?php

namespace App\Http\Actions\User;

use App\Models\User;


class ShowUserAction
{
    public function execute($id)
    {
        $user = User::findOrFail($id);
        return $user;
    }
}
