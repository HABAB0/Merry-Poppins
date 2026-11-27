<?php

namespace App\Http\Actions\Kid;

use App\Models\Kid;

class UpdateKidAction
{
    /**
     * Update the given kid and sync selected parents.
     */
    public function execute(Kid $kid, array $data): Kid
    {
        if (array_key_exists('user_ids', $data)) {
            $kid->users()->sync($data['user_ids'] ?? []);
            unset($data['user_ids']);
        }

        $kid->update($data);

        return $kid->load(['group', 'pricingPlan', 'users']);
    }
}
