<?php

namespace App\Http\Actions\Application;

use App\Models\Application;

class GetApplicationAction
{
    /**
     * Get the application with its status.
     */
    public function execute(Application $application): Application
    {
        return $application->load('applicationStatus');
    }
}
