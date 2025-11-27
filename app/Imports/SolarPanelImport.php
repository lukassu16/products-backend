<?php

namespace App\Imports;

use App\Models\ProductModel;
use App\Models\SolarPanelModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Enums\ProductTypeEnum;

class SolarPanelImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $product = ProductModel::create([
            'name'         => $row['name'] ?? null,
            'manufacturer' => $row['manufacturer'] ?? null,
            'price'        => $row['price'] ?? null,
            'description'  => $row['description'] ?? null,
            'category'     => ProductTypeEnum::SolarPanel->value,
        ]);

        SolarPanelModel::create([
            'product_id'   => $product->id,
            'power_output' => $row['power_output'] ?? null,
        ]);
    }
}
