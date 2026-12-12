<?php

namespace Inventory\Service;

use App\Models\Inventory\Idempotency;
use App\Models\Inventory\InvoiceSequence;
use App\Models\Inventory\Product;
use App\Models\Inventory\Purchase;
use App\Models\Inventory\Unit;
use App\Models\PurchaseItem;
use Common\Constants\IdempotencyTypeConstant;
use Common\Constants\InvoicePrefixConstant;
use Common\Enums\InvoiceSequenceTypeEnum;
use Common\Exceptions\CurrentFiscalYearNotFoundException;
use Exception;
use Illuminate\Support\Facades\DB;
use Inventory\Dto\PurchaseCreateDto;
use Inventory\Exception\InconvertibleUnitException;
use Inventory\Exception\MultipleSubmitException;
use Inventory\Exception\ProductNotFoundException;
use Inventory\Exception\UnitCategoryDoesNotExistException;
use Inventory\Exception\UnitNotFoundException;
use Inventory\Helper\InventoryHelper;
use Throwable;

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
     * @throws Throwable
     */
    public function createPurchase(PurchaseCreateDto $dto):void{

        $this->validateUnit($dto->productId,$dto->purchaseUnitId);
        $this->validateUnit($dto->productId,$dto->sellingUnitId);
        $this->validateRate($dto->quantity,$dto->purchaseRate,$dto->purchasePrice);

        try {
            DB::beginTransaction();
            $this->setIdempotency('here comes idempotency_key');
            $this->storePurchaseRecord($dto);
            DB::commit();
        }catch (Exception $e){
            DB::rollBack();
            throw $e;
        }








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

    /**
     * @throws CurrentFiscalYearNotFoundException
     * @throws Exception
     */
    private function storePurchaseRecord(PurchaseCreateDto $dto):void{

        $invoice_number = $this->getInvoiceNumber();
       $purchase=  Purchase::create([
            'invoice_number' => $invoice_number,
            'supplier_id' => $dto->supplier_id,
            'supplier_invoice_number' => $dto->supplier_invoice_number,
            'tax_amount' => $dto->tax_amount,
            'amount' => $dto->amount,
            'discount' => $dto->discount,
            'amount_after_discount' => $dto->getAmountAfterDiscount(),
            'grand_total'=>$dto->getGrandTotal(),
            'paid_amount'=>$dto->paid_amount,
            'payment_method_id'=>$dto->payment_method_id,
            'status'=>"active",
            'created_by'=>$dto->created_by,
            'day_book_id'=>getCurrentDayBook()->getId(),
            'fiscal_year_id'=>getCurrentFiscalYear()->getId(),
            'year_id'=>getCurrentFiscalYear()->getId(),
        ]);
        $this->createPurchaseItem($dto->items);
    }

    /*
     * type dtos
     *
     */
    private function createPurchaseItem(array $dtos,int $purchaseId):void{
        foreach($dtos as $dto){
            PurchaseItem::create([
                'product_id'=>$dto->product_id,
                "purchase_id"=>$purchaseId,
                'quantity'=>$dto->quantity,
                'unit_id'=>$dto->purchase_unit_id,
                'rate'=>$dto->rate,
                'amount'=>$dto->amount,
                'discount'=>$dto->discount,
                'tax_amount'=>$dto->tax_amount,
                'grand_total'=>$dto->getGrandTotal(),
            ]);
        }
    }

    /**
     * @throws CurrentFiscalYearNotFoundException
     */
    private function getInvoiceNumber(): string
    {
        $fiscalYear = getCurrentFiscalYear();
        $type = InvoiceSequenceTypeEnum::PURCHASE->value;

            $sequence = InvoiceSequence::firstOrCreate(
                [
                    'fiscal_year_id' => $fiscalYear->getId(),
                    'voucher_type' => $type,
                ],
                [
                    'prefix' => InvoicePrefixConstant::PURCHASE . $fiscalYear->name,
                    'next_sequence' => 1,
                ]
            );

            $sequence = InvoiceSequence::where('id', $sequence->id)
                ->lockForUpdate()
                ->first();

            $invoiceNumber = $sequence->prefix . $sequence->next_sequence;

            $sequence->increment('next_sequence');

            return $invoiceNumber;

    }

    /**
     * @throws MultipleSubmitException
     */
    public function setIdempotency(string $idempotencyKey):void{


        if(Idempotency::query()
            ->where('key',$idempotencyKey)
            ->where('type',IdempotencyTypeConstant::PURCHASE)
            ->exists()) throw new MultipleSubmitException();

       $idempotency=Idempotency::create([
            'key' => $idempotencyKey,
            'type' => IdempotencyTypeConstant::PURCHASE,
        ]);
       $idempotency->lockForUpdate();
    }


}
