<?php

namespace App\Enum;

enum UserStatus: string
{
    case ACTIVE = '1';
    case SUSPENDED = '0';
}
