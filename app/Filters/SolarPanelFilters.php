<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class SolarPanelFilters extends ProductFilters
{
    protected function filterPowerOutputMin(Builder $query, float $value): void
    {
        $query->whereHas(
            'solarPanel',
            fn($q) => $q->where('power_output', '>=', $value)
        );
    }

    protected function filterPowerOutputMax(Builder $query, float $value): void
    {
        $query->whereHas(
            'solarPanel',
            fn($q) => $q->where('power_output', '<=', $value)
        );
    }
}
