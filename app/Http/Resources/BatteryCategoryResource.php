<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class BatteryCategoryResource extends ProductCategoryResource
{
    protected function specificElements(): array
    {
        return [
            'capacity' => $this->battery?->capacity,
        ];
    }
}
