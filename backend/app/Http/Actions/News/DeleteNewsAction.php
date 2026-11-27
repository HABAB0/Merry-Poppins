<?php

namespace App\Http\Actions\News;

use App\Models\News;

class DeleteNewsAction
{
    /**
     * Create a new class instance.
     */
    public function execute(News $news): bool
    {
        return $news->delete();
    }
}
