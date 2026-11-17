<?php

namespace Inventory\Service;

use App\Models\Inventory\Product;
use App\Models\Inventory\Unit;
use Exception;
use Inventory\Dto\PurchaseCreateDto;
use Inventory\Exception\InconvertibleUnitException;
use Inventory\Exception\ProductNotFoundException;
use Inventory\Exception\UnitCategoryDoesNotExistException;
use Inventory\Exception\UnitNotFoundException;
use Inventory\Helper\InventoryHelper;

class PurchaseService
{
    public function __construct(
        private readonly InventoryHelper $inventoryHelper,
    ){

    }

    /**
     * @throws InconvertibleUnitException
     * @throws UnitNotFoundException
     * @throws ProductNotFoundException
     * @throws UnitCategoryDoesNotExistException
     * @throws Exception
     */
    public function createPurchase(PurchaseCreateDto $dto):void{

        $this->validateUnit($dto->productId,$dto->purchaseUnitId);
        $this->validateUnit($dto->productId,$dto->sellingUnitId);
        $this->validateRate($dto->quantity,$dto->purchaseRate,$dto->purchasePrice);


    }

    /**
     * @throws ProductNotFoundException
     * @throws UnitCategoryDoesNotExistException
     * @throws InconvertibleUnitException
     * @throws UnitNotFoundException
     */
    private function validateUnit(int $productId, int $unitId):void{
        $product = Product::find($productId);
        if(!$product){
            throw new ProductNotFoundException($productId);
        }
        $unitCategory = $product->unitCategory;
        if(!$unitCategory){
            throw new UnitCategoryDoesNotExistException($unitId);
        }
       $unit=Unit::find($unitId);
        if(!$unit)
            throw new UnitNotFoundException($unitId);

        if($unit->unit_category_id!=$unitCategory->getId())
            throw new InconvertibleUnitException();
    }

    /**
     * @throws Exception
     */
    private function validateRate(int $quantity, float $rate, float $price):void{
        $calculatedPrice = $quantity*$rate;
        if($calculatedPrice != $price)
            throw new Exception("price mismatched");
    }


}
