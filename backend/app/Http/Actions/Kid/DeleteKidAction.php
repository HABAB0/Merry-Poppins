<?php

namespace App\Http\Actions\Kid;

use App\Models\Kid;

class DeleteKidAction
{
    /**
     * Delete the given kid.
     */
    public function execute(Kid $kid): bool
    {
        return $kid->delete();
    }
}
