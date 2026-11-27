<?php

namespace App\Http\Actions\Kid;

use App\Models\Kid;

class GetKidAction
{
    /**
     * Get the kid with all related data.
     */
    public function execute(Kid $kid): Kid
    {
        return $kid->load(['group', 'pricingPlan', 'users']);
    }
}
