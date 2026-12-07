<?php

namespace App\Http\Actions\Worker;

use App\Models\Worker;

class CreateWorkerAction
{
    public function execute(array $data): Worker
    {
        return Worker::create($data)->load('status');
    }
}
