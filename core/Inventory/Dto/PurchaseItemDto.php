<?php

namespace Inventory\Dto;

class PurchaseItemDto
{
    public int $purchase_id;
    public int $product_id;
    public int $purchase_unit_id;
    public int $quantity;

    public float $rate = 0.0;
    public float $discount = 0.0;

    public float $amount = 0.0;
    public float $tax_amount = 0.0;

    public ?float $selling_rate = null;
    public ?int $selling_unit_id = null;

    public function getGrandTotal(): float
    {
        return $this->amount - $this->discount - $this->tax_amount;
    }
}
