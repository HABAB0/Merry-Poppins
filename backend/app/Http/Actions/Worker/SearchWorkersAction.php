<?php

namespace App\Http\Actions\Worker;

use App\Models\Worker;
use Illuminate\Database\Eloquent\Collection;

class SearchWorkersAction
{
    public function execute(string $search = '', string $statusId = ''): Collection
    {
        $search = trim($search);
        $statusId = trim($statusId);

        return Worker::query()
            ->with('status')
            ->when($search !== '', function ($builder) use ($search) {
                $builder->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('surname', 'like', "%{$search}%")
                        ->orWhere('patronymic', 'like', "%{$search}%")
                        ->orWhere('post', 'like', "%{$search}%");
                });
            })
            ->when($statusId !== '', fn ($builder) => $builder->where('status_id', $statusId))
            ->orderBy('surname')
            ->orderBy('name')
            ->get();
    }
}
