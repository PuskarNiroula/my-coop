<?php

namespace Inventory\Exception;

class MultipleSubmitException extends \Exception
{
    public function __construct(
        string $message = 'This request has already been submitted. Please do not submit it again.'
    ) {
        parent::__construct($message);
    }
}
