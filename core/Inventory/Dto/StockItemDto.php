<?php

namespace Inventory\Dto;

class StockItemDto
{
    public ?int $stockId;
    public int $productId;
    public int $quantity;
    public int $unitId;
    public float $rate;
    public int $purchaseItemId;



}
