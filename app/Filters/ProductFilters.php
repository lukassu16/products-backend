<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ProductFilters extends BaseFilters
{
    protected function filterCategory(Builder $query, string $value): void
    {
        $query->where('category', $value);
    }

    protected function filterManufacturer(Builder $query, string $value): void
    {
        $query->where('manufacturer', $value);
    }

    protected function filterPriceMin(Builder $query, float $value): void
    {
        $query->where('price', '>=', $value);
    }

    protected function filterPriceMax(Builder $query, float $value): void
    {
        $query->where('price', '<=', $value);
    }

    protected function filterSearch(Builder $query, string $value): void
    {
        $query->where(function (Builder $q) use ($value) {
            $q->where('name', $value)
                ->orWhere('manufacturer', $value)
                ->orWhere('description', $value);
        });
    }
}
