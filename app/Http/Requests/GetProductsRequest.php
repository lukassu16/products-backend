<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GetProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'manufacturer' => ['nullable', 'string'],
            'price_min'    => ['nullable', 'numeric', 'min:0'],
            'price_max'    => ['nullable', 'numeric', 'min:0'],
            'per_page'     => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }
}
