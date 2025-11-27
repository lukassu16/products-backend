<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ConnectorCategoryResource extends ProductCategoryResource
{
    protected function specificElements(): array
    {
        return [
            'connector_type' => $this->connector?->connector_type,
        ];
    }
}
