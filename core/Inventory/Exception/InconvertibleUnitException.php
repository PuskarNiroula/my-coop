<?php

namespace Inventory\Exception;
use Exception;

class InconvertibleUnitException extends Exception
{
    public function __construct(){
        parent::__construct("Product cannot be converted to selected unit for calculation please select other units");

    }

}
