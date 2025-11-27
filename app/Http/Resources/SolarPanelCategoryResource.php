<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class SolarPanelCategoryResource extends ProductCategoryResource
{
    protected function specificElements(): array
    {
        return [
            'power_output'  => $this->solarPanel?->power_output,
        ];
    }
}
