<?php

namespace App\Http\Actions\Kid;

use App\Models\Kid;

class CreateKidAction
{
    /**
     * Create a new kid and link selected parents.
     */
    public function execute(array $data): Kid
    {
        $userIds = $data['user_ids'] ?? [];
        unset($data['user_ids']);

        $kid = Kid::create($data);

        $kid->users()->sync($userIds);

        return $kid->load(['group', 'pricingPlan', 'users']);
    }
}
