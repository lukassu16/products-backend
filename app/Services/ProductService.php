<?php

namespace App\Services;

use App\Resolvers\ProductCategoryResolver;
use App\Http\Requests\GetProductsRequest;
use App\Models\ProductModel;

class ProductService
{
    public function __construct(
        protected ProductCategoryResolver $productCategoryResolver
    ) {}

    public function getProducts(GetProductsRequest $request) // LS TODO what returns?
    {
        $input = $request->all();
        $filtersClass = $this->productCategoryResolver->resolveFilters($request->all());

        $filters = $input['filters'] ?? [];
        $category = $filters['category'] ?? null;

        $resourceClassName = $this->productCategoryResolver
            ->resolveResourceClassName($category);

        return $resourceClassName::collection(
            ProductModel::query()
                ->filter($filtersClass)
                ->paginate(10)
        );
    }
}
