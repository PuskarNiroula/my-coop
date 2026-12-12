<?php

namespace Inventory\Dto;

class PurchaseCreateDto
{
    public ?int $purchase_id = null;

    public int $supplier_id;

    public string $invoice_number;
    public ?string $supplier_invoice_number = null;

    public float $amount = 0.0;
    public float $discount = 0.0;
    public float $tax_amount = 0.0;
    public float $paid_amount = 0.0;

    public ?int $payment_method_id = null;

    public string $status = 'active';
    public int $created_by;

    /** @var PurchaseItemDto[] */
    public array $items = [];

    public function addItem(PurchaseItemDto $item): void
    {
        $this->items[] = $item;
    }

    public function getAmountAfterDiscount():float{
        return $this->amount - ($this->discount);
    }
    public function getGrandTotal():float{
        return $this->amount-$this->discount-$this->tax_amount;
    }
}
