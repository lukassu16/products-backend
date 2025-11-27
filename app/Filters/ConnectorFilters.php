<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ConnectorFilters extends ProductFilters
{
    protected function filterConnectorType(Builder $query, string $value): void
    {
        $query->whereHas(
            'connector',
            fn($q) => $q->where('connector_type', $value)
        );
    }
}
