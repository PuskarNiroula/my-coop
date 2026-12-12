<?php

namespace App\Models\Inventory;

use Illuminate\Database\Eloquent\Model;

class Idempotency extends Model
{
    protected $table="idempotency_keys";
    protected $fillable=['key','type'];
}
