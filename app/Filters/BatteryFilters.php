<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class BatteryFilters extends ProductFilters
{
    protected function filterCapacityMin(Builder $query, float $value): void
    {
        $query->whereHas(
            'battery',
            fn($q) => $q->where('capacity', '>=', $value)
        );
    }

    protected function filterCapacityMax(Builder $query, float $value): void
    {
        $query->whereHas(
            'battery',
            fn($q) => $q->where('capacity', '<=', $value)
        );
    }
}
