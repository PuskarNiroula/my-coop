<?php

namespace Inventory\Helper;

use App\Models\Inventory\Unit;
use Inventory\Exception\UnitNotFoundException;

class InventoryHelper
{

    /**
     * @throws UnitNotFoundException
     */
    public function getBaseUnitOfUnit(int $unitId){
            $unit = Unit::find($unitId);
            if(!$unit)
                throw new UnitNotFoundException($unitId);

            return Unit::find($unit->category->base_unit_id);

    }

}
