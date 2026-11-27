<?php

namespace App\Http\Actions\Commentary;

use App\Models\Commentary;

class GetCommentaryAction
{
    /**
     * Get a commentary with its author.
     */
    public function execute(Commentary $commentary): Commentary
    {
        return $commentary->load('user');
    }
}
