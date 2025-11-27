<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

abstract class BaseFilters
{
    protected array $filters;

    public function __construct(array $input)
    {
        $this->filters = $input['filters'] ?? [];
    }

    public function apply(Builder $query): Builder
    {
        foreach ($this->filters as $name => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $method = sprintf(
                'filter%s',
                str_replace(' ', '', ucwords(str_replace('_', ' ', $name)))
            );

            if (method_exists($this, $method)) {
                $this->{$method}($query, $value);
            }
        }

        return $query;
    }
}
