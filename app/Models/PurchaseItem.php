<?php

namespace App\Models;

use App\Models\Inventory\Purchase;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @method static create(array $array)
 */
class PurchaseItem extends Model
{
    protected $table = 'purchase_items';
    protected $primaryKey = 'purchase_item_id';
    protected $guarded = [];
    public $timestamps = false;

    public function getId(){
        return $this->purchase_item_id;
    }


    public function purchase():BelongsTo{
        return $this->belongsTo(Purchase::class,'purchase_id','purchase_id');
    }
}
