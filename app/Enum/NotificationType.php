<?php

namespace App\Enum;


enum NotificationType: string
{
    case ADMIN = 'admin';
    case SUBSCRIPTION_EXPIRED = 'subscription_expired';
    case SUBSCRIPTION_EXPIRING_SOON = 'subscription_expiring_soon';
    case USER_SUBSCRIBED = 'user_subscribed';
    case ORDER_PREPARED = 'order_prepared';

}
