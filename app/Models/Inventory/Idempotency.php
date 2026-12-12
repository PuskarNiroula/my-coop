<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array $array)
 */
class Idempotency extends Model
{
    protected $table="idempotency_keys";
    protected $fillable=['key','type'];
    public $timestamps=false;
}
