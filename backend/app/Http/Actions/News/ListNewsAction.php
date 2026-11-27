<?php

namespace App\Http\Actions\News;

use App\Models\News;
use Illuminate\Database\Eloquent\Collection;

class ListNewsAction
{
    /**
     * Create a new class instance.
     */
    public function execute(string $search = '', string $categoryId = ''): Collection
    {
        $search = trim($search);
        $categoryId = trim($categoryId);

        return News::query()
            ->with('categories')
            ->when($search !== '', function ($builder) use ($search) {
                $builder->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categoryId !== '', fn ($builder) => $builder->whereHas(
                'categories',
                fn ($query) => $query->where('categories.id', $categoryId)
            ))
            ->latest()
            ->get();
    }
}
