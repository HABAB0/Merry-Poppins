<?php

namespace App\Http\Actions\User;

use App\Models\User;

class DeleteUserAction
{
    /**
     * Create a new class instance.
     */
    public function execute(int $id)
    {
        return User::destroy($id);
    }
}
