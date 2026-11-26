<?php

namespace App\Http\Actions\User;

use App\Models\User;

class DeleteUserAction
{
    /**
     * Create a new class instance.
     */
    public function execute(string $id)
    {
        return User::destroy($id);
    }
}
