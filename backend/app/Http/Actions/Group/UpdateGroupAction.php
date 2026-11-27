<?php

namespace App\Http\Actions\Group;

use App\Models\Group;

class UpdateGroupAction
{
    /**
     * Create a new class instance.
     */
    public function execute(Group $group, array $data): Group
    {
        $group->update($data);

        return $group;
    }
}
