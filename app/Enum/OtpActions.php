<?php

namespace App\Enum;


enum OtpActions: string
{
    case VERIFY_PHONE = 'verify-phone';
    case CHANGE_PHONE = 'change-phone';
    case RESET_PASSWORD = 'reset-password';
}
