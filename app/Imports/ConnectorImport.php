<?php

namespace App\Imports;

use App\Models\ProductModel;
use App\Models\ConnectorModel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use App\Enums\ProductTypeEnum;

class ConnectorImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $product = ProductModel::create([
            'name'         => $row['name'] ?? null,
            'manufacturer' => $row['manufacturer'] ?? null,
            'price'        => $row['price'] ?? null,
            'description'  => $row['description'] ?? null,
            'category'     => ProductTypeEnum::Connector->value,
        ]);

        ConnectorModel::create([
            'product_id'     => $product->id,
            'connector_type' => $row['connector_type'] ?? null,
        ]);
    }
}
