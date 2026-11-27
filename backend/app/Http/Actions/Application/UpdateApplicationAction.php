<?php

namespace App\Http\Actions\Application;

use App\Models\Application;
use App\Models\ApplicationStatus;

class UpdateApplicationAction
{
    /**
     * Update the given application.
     */
    public function execute(Application $application, array $data): Application
    {
        if (array_key_exists('status', $data)) {
            $data['status_id'] = ApplicationStatus::firstOrCreate(['name' => $data['status']])->id;
        }

        $application->update($data);

        return $application;
    }
}
