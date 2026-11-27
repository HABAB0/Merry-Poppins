<?php

namespace App\Http\Actions\Application;

use App\Models\Application;

class DeleteApplicationAction
{
    /**
     * Delete the given application.
     */
    public function execute(Application $application): bool
    {
        return $application->delete();
    }
}
