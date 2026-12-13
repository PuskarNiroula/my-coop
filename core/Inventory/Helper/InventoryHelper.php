<?php

namespace Inventory\Helper;

use App\Models\Inventory\Product;
use App\Models\Inventory\Unit;
use App\Models\Stock;
use App\Models\StockItem;
use Inventory\Dto\StockItemDto;
use Inventory\Exception\UnitNotFoundException;
use Throwable;

class InventoryHelper
{
    /**
     * @throws Throwable
     */
    public function updateStockMovement(StockItemDto $dto): void
    {

            $product = Product::findOrFail($dto->productId);

            $unit = Unit::find($dto->unitId);

            if (!$unit) {
                throw new UnitNotFoundException($dto->unitId);
            }

            $baseUnitId = $unit->category->base_unit_id;

            $quantity = $this->convertToBaseUnit(
                $dto->quantity,
                $unit
            );

            $stock = Stock::firstOrCreate(
                ['product_id' => $product->getId()],
                [
                    'quantity' => 0,
                    'unit_id' => $baseUnitId,
                ]
            );
            $dto->stockId = $stock->getId();

            $this->increaseStockQuantity($stock, $quantity);

            $this->createStockItem($dto, $quantity, $baseUnitId);

    }

    private function convertToBaseUnit(float $quantity, Unit $unit): float
    {
        return $quantity * $unit->conversion_rate;
    }

    private function increaseStockQuantity(Stock $stock, float $quantity): void
    {
        $stock->increment('quantity', $quantity);
    }

    private function createStockItem(
        StockItemDto $dto,
        float        $quantity,
        int          $baseUnitId
    ): void
    {
        StockItem::create([
            'stock_id' => $dto->stockId,
            'product_id' => $dto->productId,
            'quantity' => $quantity,
            'purchase_item_id' => $dto->purchaseItemId,
            'unit_id' => $baseUnitId,
            'remaining_quantity' => $quantity,
            'rate' => ($dto->rate * $dto->quantity) / $quantity,
        ]);
    }
}
