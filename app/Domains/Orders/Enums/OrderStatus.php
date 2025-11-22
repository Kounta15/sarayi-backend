<?php
namespace App\Domains\Orders\Enums;

enum OrderStatus: string
{
    case PENDING    = 'pending';
    case CONFIRMED  = 'confirmed';
    case PREPARING  = 'preparing';
    case DELIVERING = 'delivering';
    case DELIVERED  = 'delivered';
    case CANCELED   = 'canceled';
}
