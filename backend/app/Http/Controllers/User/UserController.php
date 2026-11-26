<?php

namespace App\Http\Controllers\User;

use App\Http\Actions\User\CreateUserAction;
use App\Http\Actions\User\DeleteUserAction;
use App\Http\Actions\User\GetUserAction;
use App\Http\Actions\User\GetUsersAction;
use App\Http\Actions\User\UpdateUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(GetUsersAction $action)
    {
        $users = $action->execute();

        return Inertia::render('admin/UsersPage', [
            'users' => $users,
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function create(CreateUserRequest $request, CreateUserAction $action): JsonResponse
    {
        $user= $action->execute($request->validated());

        return response()->json([
            'message' => 'Пользователь создан',
            'user' => $user,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user, GetUserAction $action)
    {
        return Inertia::render('Admin/Users/Show', [
            'user' => $action->execute($user),
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateUserRequest $request,
        User $user,
        UpdateUserAction $action
    ) {
        $action->execute($user, $request->validated());

        return response()->json([
            'message' => 'Пользователь обновлён',
            'user' => $user,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteUserAction $action, string $id): JsonResponse
    {
        $action->execute($id);

        return response()->json([
            'message' => 'Пользователь удалён',
        ]);
    }
}
