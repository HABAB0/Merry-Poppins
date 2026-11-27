<?php

namespace App\Http\Actions\Commentary;

use App\Models\Commentary;

class DeleteCommentaryAction
{
    /**
     * Delete the given commentary.
     */
    public function execute(Commentary $commentary): bool
    {
        return $commentary->delete();
    }
}
