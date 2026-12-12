<?php

namespace Inventory\Dto;

class PurchaseItemDto
{
    public int $purchase_id;
    public int $product_id;
    public int $purchase_unit_id;
    public int $quantity;
    public float $rate;
    public float $discount;

    public float $amount;
    public float $tax_amount;

    public function getGrandTotal(): float{
        return $this->amount-$this->discount-$this->tax_amount;
    }


}
