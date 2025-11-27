<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\GetProductsRequest;
use App\Services\ProductService;
use Illuminate\Support\Facades\Artisan;

class ProductController extends Controller
{
    public function __construct(private ProductService $service) {}

    public function getProducts(GetProductsRequest $request)
    {
        return $this->service->getProducts($request);
    }
}
