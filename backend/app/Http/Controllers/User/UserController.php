<?php

namespace App\Http\Controllers\User;

use App\Http\Actions\User\CreateUserAction;
use App\Http\Actions\User\DeleteUserAction;
use App\Http\Actions\User\GetUserAction;
use App\Http\Actions\User\SearchUsersAction;
use App\Http\Actions\User\UpdateUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\CreateUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, SearchUsersAction $action)
    {
        $search = (string) $request->input('search', '');
        $roleId = (string) $request->input('role_id', '');

        $users = $action->execute($search, $roleId);

        return Inertia::render('admin/UsersPage', [
            'users' => $users,
            'roles' => Role::orderBy('name')->get(['id', 'name']),
            'filters' => [
                'search' => $search,
                'role_id' => $roleId,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function create(CreateUserRequest $request, CreateUserAction $action): RedirectResponse
    {
        $action->execute($request->validated());

        return redirect()->route('admin.users');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user, GetUserAction $action): JsonResponse
    {
        return response()->json([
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
    ): RedirectResponse {
        $action->execute($user, $request->validated());

        return redirect()->route('admin.users');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function delete(DeleteUserAction $action, string $id): RedirectResponse
    {
        $action->execute($id);

        return redirect()->route('admin.users');
    }
}
