<?php

namespace Inventory\Exception;

use App\Models\Inventory\Product;
use Exception;

class UnitNotFoundException extends Exception
{
   public function __construct($id=null){
       parent::__construct("Unit with id ".$id." not found");
    }

}
