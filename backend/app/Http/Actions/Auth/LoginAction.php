<?php

namespace App\Http\Actions\Auth;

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
