<?php

namespace App\Http\Actions\Commentary;

use App\Models\Commentary;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class SortCommentariesAction
{
    /**
     * Sort commentaries by rating: best first or worst first.
     */
    public function execute(string $sort = 'best', ?int $rating = null): Collection
    {
        return $this->query($sort, $rating)->get();
    }

    /**
     * Paginate commentaries for the public reviews page.
     */
    public function paginate(string $sort = 'best', ?int $rating = null, int $perPage = 6): LengthAwarePaginator
    {
        return $this->query($sort, $rating)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Build a sorted commentaries query.
     */
    private function query(string $sort = 'best', ?int $rating = null): Builder
    {
        $direction = $sort === 'worst' ? 'asc' : 'desc';

        return Commentary::query()
            ->with('user')
            ->when($rating !== null, fn (Builder $builder) => $builder->where('rating', $rating))
            ->orderBy('rating', $direction)
            ->latest();
    }
}
