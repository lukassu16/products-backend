<?php

namespace App\Imports;

use App\Models\ProductModel;
use App\Models\BatteryModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Enums\ProductTypeEnum;

class BatteryImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $product = ProductModel::create([
            'name'         => $row['name'] ?? null,
            'manufacturer' => $row['manufacturer'] ?? null,
            'price'        => $row['price'] ?? null,
            'description'  => $row['description'] ?? null,
            'category'     => ProductTypeEnum::Battery->value,
        ]);

        BatteryModel::create([
            'product_id' => $product->id,
            'capacity'   => $row['capacity'] ?? null,
        ]);
    }
}
