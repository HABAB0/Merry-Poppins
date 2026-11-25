<?php

namespace App\Http\Actions\Auth;

use Illuminate\Support\Facades\Auth;

class LogoutAction
{
    public static function execute(): void
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
