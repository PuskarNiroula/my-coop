<?php

namespace App\Models\Inventory;

use App\Models\FiscalYear;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @method static firstOrCreate(array $array, array $array1)
 * @method static where(string $string, $id)
 */
class InvoiceSequence extends Model
{
    protected $table = 'invoice_sequence';
    public $guarded = [];


    public function fiscalYear():HasOne{
        return $this->hasOne(FiscalYear::class, 'fiscal_year_id', 'fiscal_year_id');
    }



}
