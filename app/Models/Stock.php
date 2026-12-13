<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * @method static create(array $array)
 * @method static where(string $string, int $productId)
 * @method static firstOrCreate(array $array, array $array1)
 */
class Stock extends Model
{
    protected $table = 'stocks';
    protected $primaryKey='stock_id';
    protected $guarded = [];

    public $timestamps = false;


    public function getId(){
        return $this->stock_id;
    }



    public function scopeStockOverview(Builder $query): Builder
    {
        $stockIn = DB::table('stocks')
            ->select('stock_id')
            ->selectRaw('SUM(quantity) as stock_in')
            ->groupBy('stock_id');

        $availableStock = DB::table('stock_batches')
            ->select('stock_id', 'unit_id')
            ->selectRaw('SUM(remaining_quantity) as available_stock')
            ->groupBy('stock_id', 'unit_id');

        return $query
            ->join('products', 'products.product_id', '=', 'stocks.product_id')
            ->leftJoinSub($availableStock, 'available_stock_data', function ($join) {
                $join->on('available_stock_data.stock_id', '=', 'stocks.stock_id');
            })
            ->leftJoin('units', 'units.unit_id', '=', 'products.base_unit_id')
            ->leftJoinSub($stockIn, 'stock_in_data', function ($join) {
                $join->on('stock_in_data.stock_id', '=', 'stocks.stock_id');
            })
            ->select([
                'stocks.stock_id',
                'products.name as product',
                'units.name as unit',
            ])
            ->selectRaw('
            COALESCE(stock_in_data.stock_in, 0) /
            NULLIF(units.conversion_rate, 0) as stock_in
        ')
            ->selectRaw('
            COALESCE(available_stock_data.available_stock, 0) /
            NULLIF(units.conversion_rate, 0) as available_stock
        ')
            ->selectRaw('
            (
                COALESCE(stock_in_data.stock_in, 0) -
                COALESCE(available_stock_data.available_stock, 0)
            ) / NULLIF(units.conversion_rate, 0) as stock_out
        ');
    }





}
