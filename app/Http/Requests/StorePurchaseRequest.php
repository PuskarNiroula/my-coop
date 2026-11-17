<?php

namespace App\Http\Requests;

use App\Models\Inventory\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Contracts\Validation\Validator;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }
    protected function failedValidation(Validator $validator)
    {
        parent::failedValidation($validator);
    }

    public function rules(): array
    {
        $productTypeId = Product::whereKey($this->input('product_id'))
            ->value('product_type');

        return [
            'supplier_id' => [
                'nullable',
                'integer',
                'exists:suppliers,supplier_id',
            ],

            'product_id' => [
                'required',
                'integer',
                'exists:products,product_id',
            ],

            'purchase_unit_id' => [
                'required',
                'integer',
                Rule::exists('units', 'unit_id')
                    ->where('unit_category_id', $productTypeId),
            ],

            'selling_unit_id' => [
                'required',
                'integer',
                Rule::exists('units', 'unit_id')
                    ->where('unit_category_id', $productTypeId),
            ],

            'quantity' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'purchase_price' => [
                'required',
                'numeric',
                'min:0',
            ],

            'purchase_rate' => [
                'required',
                'numeric',
                'min:0',
            ],

            'selling_rate' => [
                'required',
                'numeric',
                'min:0',
            ],

            'description' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required' => 'Please select a supplier.',
            'product_id.required' => 'Please select a product.',
            'purchase_unit_id.required' => 'Please select a purchase unit.',
            'selling_unit_id.required' => 'Please select a selling unit.',
            'quantity.gt' => 'Purchase quantity must be greater than zero.',
            'purchase_price.required' => 'Purchase price is required.',
            'purchase_rate.required' => 'Purchase rate is required.',
            'selling_rate.required' => 'Selling rate is required.',
        ];
    }
}
