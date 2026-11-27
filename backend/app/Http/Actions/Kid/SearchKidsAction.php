<?php

namespace App\Http\Actions\Kid;

use App\Models\Kid;
use Illuminate\Database\Eloquent\Collection;

class SearchKidsAction
{
    /**
     * Search kids by name, group or parent.
     */
    public function execute(string $search = '', string $groupId = ''): Collection
    {
        $search = trim($search);
        $groupId = trim($groupId);

        return Kid::query()
            ->with(['group', 'pricingPlan', 'users'])
            ->when($search !== '', function ($builder) use ($search) {
                $builder->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('surname', 'like', "%{$search}%")
                        ->orWhere('patronymic', 'like', "%{$search}%")
                        ->orWhereHas('group', fn ($groupQuery) => $groupQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('users', fn ($userQuery) => $userQuery
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('surname', 'like', "%{$search}%"));
                });
            })
            ->when($groupId !== '', fn ($builder) => $builder->where('group_id', $groupId))
            ->orderBy('surname')
            ->orderBy('name')
            ->get();
    }
}
