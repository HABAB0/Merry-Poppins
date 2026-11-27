<?php

namespace App\Http\Actions\Group;

use App\Models\Group;

class GetGroupAction
{
    /**
     * Create a new class instance.
     */
    public function execute(Group $group): Group
    {
        return $group->load('kids');
    }
}
