<?php

namespace App\Http\Actions\News;

use App\Models\News;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ListNewsAction
{
    /**
     * List news for admin/public pages.
     */
    public function execute(string $search = '', string $categoryId = ''): Collection
    {
        return $this->query($search, $categoryId)->get();
    }

    /**
     * Paginate news for public pages.
     */
    public function paginate(string $search = '', string $categoryId = '', int $perPage = 6): LengthAwarePaginator
    {
        return $this->query($search, $categoryId)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Build a filtered news query.
     */
    private function query(string $search = '', string $categoryId = ''): Builder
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
            ->latest();
    }
}
