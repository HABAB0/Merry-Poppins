<?php

namespace App\Http\Actions\News;

use App\Models\News;

class GetNewsAction
{
    /**
     * Create a new class instance.
     */
    public function execute(News $news): News
    {
        return $news->load('categories');
    }
}
