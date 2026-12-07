<?php

namespace App\Http\Actions\Worker;

use App\Models\Worker;

class UpdateWorkerAction
{
    public function execute(Worker $worker, array $data): Worker
    {
        $worker->update($data);

        return $worker->load('status');
    }
}
