<?php

namespace App\Http\Actions\Worker;

use App\Models\Worker;

class DeleteWorkerAction
{
    public function execute(Worker $worker): void
    {
        $worker->delete();
    }
}
