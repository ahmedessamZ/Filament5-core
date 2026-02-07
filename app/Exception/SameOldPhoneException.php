<?php

namespace App\Exception;

class SameOldPhoneException extends CustomException
{
    public function __construct()
    {
        parent::__construct(__("same_old_phone_exception"), 0);
    }
}
