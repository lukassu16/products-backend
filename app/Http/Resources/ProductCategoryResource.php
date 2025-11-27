<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return array_merge(
            $this->commonElements(),
            $this->specificElements()
        );
    }

    protected function commonElements(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'manufacturer' => $this->manufacturer,
            'price' => $this->price,
            'description' => $this->description,
            'category' => str_replace('_', ' ', $this->category),
        ];
    }

    protected function specificElements(): array
    {
        return [];
    }
}
