<?php

namespace Inventory\Exception;

use App\Models\Inventory\Product;
use Exception;

class ProductNotFoundException extends Exception
{
   public function __construct($id=null){
       parent::__construct("Product with id ".$id." not found");
    }

}
