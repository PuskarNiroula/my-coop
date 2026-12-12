<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array $array)
 */
class Purchase extends Model
{
    protected $table = 'purchases';
    protected $primaryKey = 'purchase_id';
    protected $guarded = [];

    public function getId():?int{
        return $this->purchase_id;
    }



}
