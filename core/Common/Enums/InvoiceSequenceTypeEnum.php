<?php

namespace Common\Enums;

enum InvoiceSequenceTypeEnum:string
{
    case PURCHASE ="purchase";
    case PURCHASE_RETURN ="purchase_return";
    case SALE ="sale";
    case SALE_RETURN ="sale_return";


    public static function getAsArray():array{
        return [
            self::PURCHASE,
            self::PURCHASE_RETURN,
            self::SALE,
            self::SALE_RETURN
        ];
    }

}
