<?php

namespace App\Http\Controllers\InventoryManagement;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseRequest;
use App\Models\Inventory\InventoryTransaction;
use App\Models\Inventory\Product;
use App\Models\Inventory\Supplier;
use App\Models\PaymentMethod;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inventory\Dto\PurchaseCreateDto;
use PaymentMethod\Enum\PaymentMethodStatusEnum;
use Saving\Exception\PaymentMethodNotFoundException;

class PurchaseController extends Controller
{
    public function index(){
        $purchases=InventoryTransaction::where('transaction_type','purchase')
            ->orderBy('transaction_date','desc')->paginate(10);
        return view('inventory.purchase.index',compact('purchases'));
    }
    public function create(){
        $paymentMethods = PaymentMethod::where('status',PaymentMethodStatusEnum::ACTIVE)->get();
        $suppliers=Supplier::where('status','active')->get();
        $products=Product::where('status','active')->get();
        return view('inventory.purchase.create',compact(['suppliers','products','paymentMethods']));
    }
    public function edit(int $id){
        //todo
    }
    public function store(StorePurchaseRequest $request){
        return response()->json([
            'success'=>true,
            'message'=>'Purchase added successfully',
            'data'=>$request->all()
        ]);

        $dto = new PurchaseCreateDto();
        $dto->fromArray($request);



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
