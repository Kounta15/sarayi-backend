<?php
namespace App\Domains\Payments\Enums;

enum PaymentStatus: string
{
    case PENDING   = 'pending';
    case AUTHORIZED= 'authorized';
    case PAID      = 'paid';
    case FAILED    = 'failed';
    case REFUNDED  = 'refunded';
    case CANCELED  = 'canceled';
}
