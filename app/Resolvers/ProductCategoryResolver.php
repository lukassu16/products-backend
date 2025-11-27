<?php

namespace App\Resolvers;

use App\Filters\BaseFilters;
use App\Filters\BatteryFilters;
use App\Filters\SolarPanelFilters;
use App\Filters\ConnectorFilters;
use App\Filters\ProductFilters;
use App\Http\Resources\BatteryCategoryResource;
use App\Http\Resources\ConnectorCategoryResource;
use App\Http\Resources\ProductCategoryResource;
use App\Http\Resources\SolarPanelCategoryResource;
use App\Enums\ProductTypeEnum;

class ProductCategoryResolver
{
    public function resolveFilters(array $input): BaseFilters
    {
        $filters = $input['filters'] ?? [];
        $category = $filters['category'] ?? null;

        return match ($category) {
            ProductTypeEnum::Battery->value => new BatteryFilters($input),
            ProductTypeEnum::SolarPanel->value => new SolarPanelFilters($input),
            ProductTypeEnum::Connector->value => new ConnectorFilters($input),
            default => new ProductFilters($input),
        };
    }

    public function resolveResourceClassName(?string $category): String
    {
        return match ($category) {
            ProductTypeEnum::Battery->value => BatteryCategoryResource::class,
            ProductTypeEnum::SolarPanel->value => SolarPanelCategoryResource::class,
            ProductTypeEnum::Connector->value => ConnectorCategoryResource::class,
            default => ProductCategoryResource::class,
        };
    }
}
