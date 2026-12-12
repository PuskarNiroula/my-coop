<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array $array)
 */
class StockItem extends Model
{
    protected $table = 'stock_batches';
    protected $guarded = [];
}
