<?php

namespace App\Http\Actions\Group;

use App\Models\Group;

class CreateGroupAction
{
    /**
     * Create a new class instance.
     */
    public function execute(array $data): Group
    {
        return Group::create($data);
    }
}
