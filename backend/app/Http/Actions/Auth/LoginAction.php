<?php

namespace App\Http\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LoginAction
{
    /**
     * Create a new class instance.
     */
    public function execute(array $credentials): bool
    {
        return Auth::attempt($credentials);
    }
}
