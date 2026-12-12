<?php

namespace Inventory\Dto;

class PurchaseCreateDto
{
    public ?int $purchase_id = null;

    public string $idempotency_key;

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

    public array $items = [];

    public function addItem(PurchaseItemDto $item): void
    {
        $this->items[] = $item;
    }

    public function fromArray(array $data): self
    {
        $this->supplier_id = (int) $data['vendor_id'];
        $this->invoice_number = $data['invoice_number'] ?? '';
        $this->supplier_invoice_number = $data['supplier_invoice_number'] ?? null;

        $this->discount = (float) ($data['discount'] ?? 0);
        $this->idempotency_key = $data['idempotency_key'];
        $this->paid_amount = (float) ($data['paid_amount'] ?? 0);
        $this->payment_method_id = isset($data['payment_method_id'])
            ? (int) $data['payment_method_id']
            : null;

        foreach ($data['items'] as $itemData) {
            $item = new PurchaseItemDto();

            $item->product_id = (int) $itemData['product_id'];
            $item->purchase_unit_id = (int) $itemData['purchase_unit_id'];
            $item->quantity = (int) $itemData['quantity'];

            $item->amount = (float) $itemData['purchase_price'];
            $item->rate = (float) $itemData['purchase_rate'];
            $item->discount = (float) ($itemData['discount'] ?? 0);

            $item->selling_rate = isset($itemData['selling_rate'])
                ? (float) $itemData['selling_rate']
                : null;

            $item->selling_unit_id = isset($itemData['selling_unit_id'])
                ? (int) $itemData['selling_unit_id']
                : null;

            $this->addItem($item);
        }

        $this->amount = array_sum(
            array_map(fn($item) => $item->amount, $this->items)
        );

        return $this;
    }

    public function getAmountAfterDiscount(): float
    {
        return $this->amount - $this->discount;
    }

    public function getGrandTotal(): float
    {
        return $this->amount - $this->discount - $this->tax_amount;
    }
}
