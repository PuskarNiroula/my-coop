<?php

use App\Http\Controllers\AuthenticationController;
use App\Http\Controllers\DayBookController;
use App\Http\Controllers\Expense\ExpenseHeadController;
use App\Http\Controllers\Expense\ExpenseRecordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InterestController;
use App\Http\Controllers\InventoryManagement\CustomerController;
use App\Http\Controllers\InventoryManagement\ProductController;
use App\Http\Controllers\InventoryManagement\PurchaseController;
use App\Http\Controllers\InventoryManagement\Stock\StockController;
use App\Http\Controllers\InventoryManagement\SupplierController;
use App\Http\Controllers\InventoryManagement\UnitCategoryController;
use App\Http\Controllers\InventoryManagement\UnitController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Savings\DepositController;
use App\Http\Controllers\Savings\SavingController;
use App\Http\Controllers\Savings\SavingReportsController;
use App\Http\Controllers\Savings\WithdrawalController;
use App\Http\Controllers\Setup\AccountSetupController;
use App\Http\Controllers\Setup\FiscalYearSetupController;
use App\Http\Controllers\Setup\PaymentSetupController;
use App\Http\Controllers\Setup\YearSetupController;
use Illuminate\Support\Facades\Route;


Route::controller(AuthenticationController::class)->group(function () {
    Route::get('/',"login")->name('web.login');
    Route::get('/login',"login")->name('login');

    Route::post('/login',"authenticate")->name('login');

});


Route::middleware(['auth'])->group(function () {


    Route::controller(HomeController::class)->group(function () {
        Route::get('/dashboard', "index")->name('home');
    });


    Route::controller(MemberController::class)->prefix('/members')->group(function () {
        Route::get('/create', "createMember")->name('member.create');
        Route::post('/store', "storeMember")->name('members.store');
        Route::get('/import', 'import')->name('members.import');
        Route::post('/import', 'importMembers')->name('members.import.store');
        Route::get('/', 'index')->name('members.index');
        Route::get('/{member}/edit', 'edit')->name('member.edit');
        Route::put('/{member}/update', 'update')->name('member.update');
    });

    Route::controller(SavingController::class)->prefix('/savings')->group(function () {Route::get('/','index')->name('savings.index');

        Route::get('/accounts','savingAccounts')->name('savings.accounts');
        Route::get('/accounts/create','create')->name('savings.create');
        Route::post('/accounts/store','storeSaving')->name('savings.store');
        Route::get('/accounts/import','import')->name('savings.import');
        Route::post('/accounts/import','importBulk')->name('saving-accounts.import');;
        Route::get('/saving/accounts/import-template', "downloadTemplate")->name('saving-accounts.import-template');

    });


    Route::controller(DayBookController::class)->prefix('/day-books')->group(function () {
        Route::get('/','index')->name('daybook.index');
        Route::get('/create','create')->name('daybook.create');
        Route::post('/store','store')->name('daybook.store');
        Route::get('/{dayBook}/transactions','viewTransaction')->name('daybook.transaction');
        Route::post('/{dayBook}/close','close')->name('daybook.close');
    });

    Route::controller(AccountSetupController::class)->prefix('/account-setup')->group(function () {
        Route::get('/','index')->name('account-types.index');
        Route::get('/create','create')->name('account-types.create');
        Route::post('/store','store')->name('account-types.store');
        Route::patch('{accountTypeId}/activate','activate')->name('account-types.activate');
        Route::patch('/{accountTypeId}/deactivate','deactivate')->name('account-types.deactivate');
        Route::get('/{accountType}/edit','edit')->name('account-types.edit');
        Route::post('/{accountType}/update','update')->name('account-types.update');

    });


    Route::controller(FiscalYearSetupController::class)->prefix('/fiscal-year-setup')->group(function () {
        Route::get('/','index')->name('fiscal-year.index');
        Route::get('/create','create')->name('fiscal-year.create');
        Route::post('/store','store')->name('fiscal-year.store');
        Route::patch('{yearId}/activate','activate')->name('fiscal-year.activate');
        Route::patch('{yearId}/deactivate}','deactivate')->name('fiscal-year.deactivate');
        Route::patch('/{yearId}/mark-as-current','markCurrent')->name('fiscal-year.mark-current');
        Route::patch('/{yearId}/close','close')->name('fiscal-year.close');
        Route::get('/{yearId}/edit','edit')->name('fiscal-year.edit');
        Route::put('/{yearId}/update','update')->name('fiscal-year.update');
    });

    Route::controller(YearSetupController::class)->prefix('/year-setup')->group(function () {
        Route::get('/','index')->name('year.index');
        Route::get('/create','create')->name('year.create');
        Route::post('/store','store')->name('year.store');
        Route::patch('{yearId}/activate','activate')->name('year.activate');
        Route::patch('{yearId}/deactivate','deactivate')->name('year.deactivate');
        Route::get('/{year}/edit','edit')->name('year.edit');
        Route::put('/{year}/update','update')->name('year.update');
        Route::patch('/{yearId}/mark-as-current','markAsCurrent')->name('year.mark-current');
    });

    Route::controller(DepositController::class)->prefix('/deposits')->group(function () {
        Route::get('/create','index')->name('savings.deposit.create');
        Route::post('/store','makeDeposit')->name('savings.deposit.store');
    });

    Route::controller(WithdrawalController::class)->prefix('/withdrawals')->group(function () {
        Route::get('/create','index')->name('withdrawals.index');
        Route::get('/{memberId}/get-balance','getMemberAmount')->name('withdrawals.get-balance');
        Route::post('/store','store')->name('withdrawals.store');

    });

    Route::controller(SavingReportsController::class)->prefix('/savings/reports')->group(function () {
        Route::get('/','index')->name('saving-reports.index');
        Route::patch('{reportId}/cancel','cancel')->name('saving-reports.cancel');
    });

    Route::controller(InterestController::class)->prefix('/savings/interest')->group(function () {
        Route::get('/','index')->name('savings.interests.index');
        Route::get('/get-statement','getStatement')->name('savings.get-statement');
        Route::get('/calculate','calculateInterest')->name('savings.interest.calculate');
        Route::get('{recordId}/get-transaction','getTransaction')->name('savings.interest.get-transaction');
        Route::put('{recordId}/cancel','cancelInterestRecord')->name('interest.cancel');
    });

    Route::controller(ExpenseHeadController::class)->prefix('/expenses/expense-head')->group(function () {
        Route::get('/','index')->name('expenses.index');
        Route::get('/create','create')->name('expenses.create');
        Route::post('/store','store')->name('expenses.store');
        Route::patch('{recordId}/activate','activate')->name('expenses.activate');
        Route::patch('{recordId}/deactivate','deactivate')->name('expenses.deactivate');
        Route::get('{recordId}/edit','edit')->name('expenses.edit');
        Route::put('{recordId}/update','update')->name('expenses.update');
    });

    Route::controller(ExpenseRecordController::class)->prefix('/expenses/records')->group(function () {
        Route::get('/','index')->name('expense.records.index');
        Route::get('/create','create')->name('expense.records.create');
        Route::post('/store','store')->name('expense.records.store');
        Route::patch('{recordId}/activate','activate')->name('expense.records.activate');
        Route::patch('{recordId}/deactivate','deactivate')->name('expense.records.deactivate');
        Route::get('{recordId}/edit','edit')->name('expense.records.edit');
        Route::put('{recordId}/update','update')->name('expense.records.update');
        Route::get('/reports','report')->name('expense.records.reports');
    });

    Route::controller(PaymentSetupController::class)->prefix('/payment-setup')->group(function () {
        Route::get('/','index')->name('payment-setup.index');
        Route::get('/create','create')->name('payment-setup.create');
        Route::post('/store','store')->name('payment-setup.store');
        Route::patch('{methodId}/activate','activate')->name('payment-setup.activate');
        Route::patch('{methodId}/deactivate','deactivate')->name('payment-setup.deactivate');
        Route::get('{methodId}/edit','edit')->name('payment-setup.edit');
        Route::put('{methodId}/update','update')->name('payment-setup.update');
        Route::get('/transfer','transfer')->name('payment-setup.transfer');
        Route::post('/transfer/store','transferStore')->name('payment-setup.transfer.store');

    });

    Route::prefix('inventory')->group(function () {
        Route::controller(UnitController::class)->prefix('/units')->group(function () {
            Route::get('/','index')->name('inventory.units.index');
            Route::get('/create','create')->name('inventory.units.create');
            Route::get('/{unitId}/edit','edit')->name('inventory.units.edit');
            Route::put('/{unitId}/update','update')->name('inventory.units.update');
            Route::post('/store','store')->name('inventory.units.store');
            Route::patch('/{unitId}/deactivate','deactivate')->name('inventory.units.deactivate');
            Route::patch('/{unitId}/activate','activate')->name('inventory.units.activate');
            Route::get('{unitCategoryId}/get-units','getUnitByCategory')->name('inventory.units.get-units');
        });
        Route::controller(UnitCategoryController::class)->prefix('/category')->group(function () {
            Route::get('/','index')->name('inventory.category.index');
            Route::get('/create','create')->name('inventory.category.create');
            Route::post('/store','store')->name('inventory.category.store');
            Route::patch('{categoryId}/activate','activate')->name('inventory.category.activate');
            Route::patch('{categoryId}/deactivate','deactivate')->name('inventory.category.deactivate');
            Route::get('{categoryId}/edit','edit')->name('inventory.category.edit');
            Route::put('{categoryId}/update','update')->name('inventory.category.update');
        });
        Route::controller(SupplierController::class)->prefix('/suppliers')->group(function () {
            Route::get('/','index')->name('suppliers.index');
            Route::get('/create','create')->name('suppliers.create');
            Route::post('/store','store')->name('suppliers.store');
            Route::patch('{supplierId}/activate','activate')->name('suppliers.activate');
            Route::patch('{supplierId}/deactivate','deactivate')->name('suppliers.deactivate');
            Route::get('{supplierId}/edit','edit')->name('suppliers.edit');
            Route::put('{supplierId}/update','update')->name('suppliers.update');
        });
        Route::controller(ProductController::class)->prefix('/products')->group(function () {
            Route::get('/','index')->name('products.index');
            Route::get('/create','create')->name('products.create');
            Route::post('/store','store')->name('products.store');
            Route::patch('{productId}/activate','activate')->name('products.activate');
            Route::patch('{productId}/deactivate','deactivate')->name('products.deactivate');
            Route::get('{productId}/edit','edit')->name('products.edit');
            Route::put('{productId}/update','update')->name('products.update');
            Route::get('/{id}/units', 'getUnitsByProductId')->name('products.get-units');

        });
        Route::controller(CustomerController::class)->prefix('/customers')->group(function () {
            Route::get('/','index')->name('customers.index');
            Route::get('/create','create')->name('customers.create');
            Route::post('/store','store')->name('customers.store');
            Route::patch('{customerId}/activate','activate')->name('customers.activate');
            Route::patch('{customerId}/deactivate','deactivate')->name('customers.deactivate');
            Route::get('{customerId}/edit','edit')->name('customers.edit');
            Route::put('{customerId}/update','update')->name('customers.update');

        });
        Route::controller(PurchaseController::class)->prefix('/purchases')->group(function () {
            Route::get('/','index')->name('purchases.index');
        });
        Route::controller(PurchaseController::class)->prefix('/purchases')->group(function () {
            Route::get('/','index')->name('purchases.index');
            Route::get('/create','create')->name('purchases.create');
            Route::post('/store','store')->name('purchases.store');
            Route::patch('{purchaseId}/activate','activate')->name('purchases.activate');
            Route::patch('{purchaseId}/deactivate','deactivate')->name('purchases.deactivate');
            Route::get('{purchaseId}/edit','edit')->name('purchases.edit');
            Route::put('{purchaseId}/update','update')->name('purchases.update');
        });
        Route::controller(StockController::class)->prefix('/stock')->group(function () {
            Route::get('/','index')->name('stock.index');
            Route::get('/create','create')->name('stock.create');
        });

    });



});
