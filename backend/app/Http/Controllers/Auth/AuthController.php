<?php

namespace App\Http\Controllers\Auth;

use App\Http\Actions\Auth\LoginAction;
use App\Http\Actions\Auth\LogoutAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\LoginUserRequest;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    public function login(LoginUserRequest $request, LoginAction $action): RedirectResponse
    {
        if (! $action->execute($request->validated())) {
            return back()->withErrors([
                'login' => 'Неверный логин или пароль',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function logout(): RedirectResponse
    {
        LogoutAction::execute();

        return redirect('/');
    }
}
