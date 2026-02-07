<?php

namespace App\Enum;

enum TransactionStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case FAILED = 'failed';
    case REFUNDED = 'refunded';
    case FAILED_REFUNDED = 'failed_refunded';
    case CANCELLED = 'cancelled';
}
