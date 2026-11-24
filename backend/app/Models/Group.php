<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class Group extends Model
{
    /**
     * @return HasMany<Kid, $this>
     */
    public function kids(): HasMany
    {
        return $this->hasMany(Kid::class);
    }
}
