<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
