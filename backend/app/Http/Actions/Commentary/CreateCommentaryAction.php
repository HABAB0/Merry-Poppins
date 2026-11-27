<?php

namespace App\Http\Actions\Commentary;

use App\Models\Commentary;

class CreateCommentaryAction
{
    /**
     * Create a new commentary.
     */
    public function execute(array $data): Commentary
    {
        return Commentary::create($data)->load('user');
    }
}
