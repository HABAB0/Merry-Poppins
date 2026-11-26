<?php

namespace App\Http\Actions\User;

use App\Models\User;

class UpdateUserAction
{
    /**
     * Create a new class instance.
     */
    public function execute(User $user, array $data): User
    {
        $user->update($data);

        return $user;
    }
}
