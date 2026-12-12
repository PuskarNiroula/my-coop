<?php

namespace App\Http\Controllers\InventoryManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseRequest;
use App\Models\Inventory\InventoryTransaction;
use App\Models\Inventory\Product;
use App\Models\Inventory\Supplier;
use App\Models\PaymentMethod;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inventory\Dto\PurchaseCreateDto;
use Inventory\Service\PurchaseService;
use PaymentMethod\Enum\PaymentMethodStatusEnum;
use Saving\Exception\PaymentMethodNotFoundException;
use Throwable;

class PurchaseController extends Controller
{

    public function __construct(
        private PurchaseService $purchaseService,
    ){}

    public function index(){
        $purchases=InventoryTransaction::where('transaction_type','purchase')
            ->orderBy('transaction_date','desc')->paginate(10);
        return view('inventory.purchase.index',compact('purchases'));
    }
    public function create(){
        $idempotencyKey = Str::uuid()->toString();
        $paymentMethods = PaymentMethod::where('status',PaymentMethodStatusEnum::ACTIVE)->get();
        $suppliers=Supplier::where('status','active')->get();
        $products=Product::where('status','active')->get();
        return view('inventory.purchase.create',compact(['suppliers','products','paymentMethods','idempotencyKey']));
    }
    public function edit(int $id){
        //todo
    }

    /**
     * @throws Throwable
     */

    public function store(StorePurchaseRequest $request)
    {
        try {
            $dto = new PurchaseCreateDto()->fromArray(
                $request->validated()
            );

            $dto->created_by = auth()->id();

            $this->purchaseService->createPurchase($dto);

            return redirect()
                ->route('purchases.index')
                ->with('success', 'Purchase added successfully');

        } catch (Throwable $exception) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }
    }





    public function update(Request $request,int $id){
        //todo
    }
    public function activate(int $id){
        //todo
    }
    public function deactivate(int $id){
        //todo
    }

}
