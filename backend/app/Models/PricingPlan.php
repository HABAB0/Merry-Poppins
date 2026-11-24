<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'age', 'time', 'price', 'advantages'])]
class PricingPlan extends Model
{
    /**
     * @return HasMany<Kid, $this>
     */
    public function kids(): HasMany
    {
        return $this->hasMany(Kid::class, 'pricing_plans_id');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }
}
