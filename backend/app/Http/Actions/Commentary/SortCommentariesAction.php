<?php

namespace App\Http\Actions\Commentary;

use App\Models\Commentary;
use Illuminate\Database\Eloquent\Collection;

class SortCommentariesAction
{
    /**
     * Sort commentaries by rating: best first or worst first.
     */
    public function execute(string $sort = 'best'): Collection
    {
        $direction = $sort === 'worst' ? 'asc' : 'desc';

        return Commentary::query()
            ->with('user')
            ->orderBy('rating', $direction)
            ->latest()
            ->get();
    }
}
