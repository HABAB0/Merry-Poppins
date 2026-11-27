<?php

namespace App\Http\Actions\Application;

use App\Models\Application;
use Illuminate\Database\Eloquent\Collection;

class SearchApplicationsAction
{
    /**
     * Search applications by name, phone or comment.
     */
    public function execute(string $search = '', string $status = ''): Collection
    {
        $search = trim($search);
        $status = trim($status);

        return Application::query()
            ->with('applicationStatus')
            ->when($search !== '', function ($builder) use ($search) {
                $builder->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('comment', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($builder) => $builder->where('status', $status))
            ->latest()
            ->get();
    }
}
