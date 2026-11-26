<?php

namespace App\Http\Controllers\Auth;

use App\Http\Actions\Auth\LoginAction;
use App\Http\Actions\Auth\LogoutAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\LoginUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(LoginAction $request, LoginUserRequest $action): RedirectResponse
    {
        if (!$action->execute($request->validated())) {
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
