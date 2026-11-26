<?php

namespace App\Http\Actions\User;

use App\Models\User;

class GetUsersAction
{
    /**
     * Create a new class instance.
     */
    public function execute()
    {
        return User::with('role')->latest()->get();
    }
}
