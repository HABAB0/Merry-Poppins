<?php

namespace App\Http\Actions\User;

use App\Models\User;

class GetUserAction
{
    /**
     * Create a new class instance.
     */
    public function execute(User $user): User
    {
        return $user->load('role');
    }
}
