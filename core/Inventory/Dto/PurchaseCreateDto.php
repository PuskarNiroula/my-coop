<?php

namespace Inventory\Dto;

class PurchaseCreateDto
{
    public ?int $supplierId;
    public int $productId;
    public int $purchaseUnitId;
    public int $sellingUnitId;
    public int $quantity;
    public float $purchasePrice;
    public float $purchaseRate;
    public float $sellingRate;
    public ?string $description;

    public function fromArray(array $data):void{
        $this->supplierId = $data["supplier_id"];
        $this->productId = $data["product_id"];
        $this->purchaseUnitId = $data["purchase_unit_id"];
        $this->sellingUnitId = $data["selling_unit_id"];
        $this->quantity = $data["quantity"];
        $this->purchasePrice = $data["purchase_price"];
        $this->sellingRate = $data["selling_rate"];
        $this->description = $data["description"];
    }


}
