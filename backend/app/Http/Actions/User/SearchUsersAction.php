<?php

namespace App\Http\Actions\User;

use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SearchUsersAction
{
    /**
     * Create a new class instance.
     */
    public function execute(string $search, string $roleId = ''): Collection
    {
        $search = trim($search);
        $roleId = trim($roleId);

        return User::query()
            ->with('role')
            ->when($search !== '', function ($builder) use ($search) {
                $builder->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('surname', 'like', "%{$search}%")
                        ->orWhere('patronymic', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('login', 'like', "%{$search}%");
                });
            })
            ->when($roleId !== '', fn ($builder) => $builder->where('role_id', $roleId))
            ->latest()
            ->get();
    }
}
