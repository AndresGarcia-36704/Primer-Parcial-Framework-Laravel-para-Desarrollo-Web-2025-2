<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'product_price' => 'required|numeric|min:0',
            'product_stock' => 'required|integer|min:0',
            'product_status' => 'required|boolean',
            'barcode' => 'nullable|string|max:100|unique:products,barcode,' . $this->route('product')->id_product,
            'fk_category_product' => 'sometimes|required|exists:categories,id',
        ];
    }
}
