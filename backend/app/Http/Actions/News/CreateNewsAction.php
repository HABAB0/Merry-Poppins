<?php

namespace App\Http\Actions\News;

use App\Models\News;

class CreateNewsAction
{
    /**
     * Create a new class instance.
     */
    public function execute(array $data): News
    {
        $categoryIds = $data['category_ids'] ?? [];
        unset($data['category_ids']);

        $news = News::create($data);
        $news->categories()->sync($categoryIds);

        return $news->load('categories');
    }
}
