<?php

namespace App\Http\Actions\Group;

use App\Models\Group;
use Illuminate\Database\Eloquent\Collection;

class SearchGroupsAction
{
    /**
     * Create a new class instance.
     */
    public function execute(string $search): Collection
    {
        $search = trim($search);

        return Group::query()
            ->with('kids')
            ->when($search !== '', fn ($builder) => $builder->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();
    }
}
