<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['status_id', 'name', 'surname', 'patronymic', 'experience', 'post', 'certificates'])]
class Worker extends Model
{
    use HasUuids;

    /**
     * @return BelongsTo<WorkerStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(WorkerStatus::class);
    }

    /**
     * @return BelongsToMany<Lesson, $this>
     */
    public function lessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'workers_lessons');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'experience' => 'integer',
        ];
    }
}
