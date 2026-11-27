<?php

namespace App\Http\Actions\Commentary;

use App\Models\Commentary;

class UpdateCommentaryAction
{
    /**
     * Update the given commentary.
     */
    public function execute(Commentary $commentary, array $data): Commentary
    {
        $commentary->update($data);

        return $commentary->load('user');
    }
}
