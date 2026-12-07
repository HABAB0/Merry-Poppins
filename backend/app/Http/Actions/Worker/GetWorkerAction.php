<?php

namespace App\Http\Actions\Worker;

use App\Models\Worker;

class GetWorkerAction
{
    public function execute(Worker $worker): Worker
    {
        return $worker->load('status');
    }
}
