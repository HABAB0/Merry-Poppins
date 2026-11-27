<?php

namespace App\Http\Actions\Group;

use App\Models\Group;

class DeleteGroupAction
{
    /**
     * Create a new class instance.
     */
    public function execute(Group $group): bool
    {
        $group->kids()->update(['group_id' => null]);

        return $group->delete();
    }
}
