<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'idempotency_key' => 'required|string',
            'vendor_id' => 'required|integer|exists:suppliers,supplier_id',

            'invoice_number' => 'nullable|string|max:100',
            'supplier_invoice_number' => 'nullable|string|max:100',

            'discount' => 'nullable|numeric|min:0',
            'payment_method_id' => 'required|integer|exists:payment_methods,payment_method_id',
            'paid_amount' => 'required|numeric|min:0',

            'items' => 'required|array|min:1',

            'items.*.product_id' => 'required|integer|exists:products,product_id',
            'items.*.purchase_unit_id' => 'required|integer|exists:units,unit_id',
            'items.*.quantity' => 'required|integer|min:1',

            'items.*.purchase_price' => 'required|numeric|min:0',
            'items.*.purchase_rate' => 'required|numeric|min:0',

            'items.*.discount' => 'nullable|numeric|min:0',

            'items.*.selling_rate' => 'required|numeric|min:0',
            'items.*.selling_unit_id' => 'required|integer|exists:units,unit_id',
        ];
    }

    public function messages(): array
    {
        return [
            'vendor_id.required' => 'Please select a vendor.',
            'items.required' => 'At least one purchase item is required.',
            'items.*.product_id.required' => 'Please select a product.',
            'items.*.quantity.min' => 'Quantity must be greater than zero.',
            'paid_amount.required' => 'Paid amount is required.',
        ];
    }
}
