<?php

namespace App\Http\Actions\News;

use App\Models\News;

class UpdateNewsAction
{
    /**
     * Create a new class instance.
     */
    public function execute(News $news, array $data): News
    {
        $categoryIds = null;

        if (array_key_exists('category_ids', $data)) {
            $categoryIds = $data['category_ids'] ?? [];
            unset($data['category_ids']);
        }

        if ($data !== []) {
            $news->update($data);
        }

        if ($categoryIds !== null) {
            $news->categories()->sync($categoryIds);
        }

        return $news->load('categories');
    }
}
