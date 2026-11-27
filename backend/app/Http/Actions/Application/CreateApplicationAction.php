<?php

namespace App\Http\Actions\Application;

use App\Models\Application;
use App\Models\ApplicationStatus;

class CreateApplicationAction
{
    /**
     * Create a new application.
     */
    public function execute(array $data): Application
    {
        $status = ApplicationStatus::firstOrCreate(['name' => $data['status']]);

        $data['status_id'] = $status->id;

        return Application::create($data);
    }
}
