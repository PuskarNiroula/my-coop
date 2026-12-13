<?php

namespace App\Http\Controllers\InventoryManagement\Stock;

use App\DataTables\StockOverviewDataTable;
use App\Http\Controllers\Controller;
use App\Models\Stock;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{


    public function index(StockOverviewDataTable $dataTable)
    {
        $overview = Stock::query()->stockOverview()->toBase();

        $stocks = DB::query()->fromSub($overview, 'stock_overview');

        return $dataTable->render('inventory.stock.index', [
            'totalItems' => (clone $stocks)->count(),

            'inStock' => (clone $stocks)
                ->where('available_stock', '>', 0)
                ->count(),

            'lowStock' => (clone $stocks)
                ->where('available_stock', '>', 0)
                ->where('available_stock', '<=', 10)
                ->count(),

            'outOfStock' => (clone $stocks)
                ->where('available_stock', '<=', 0)
                ->count(),
        ]);
    }


}
