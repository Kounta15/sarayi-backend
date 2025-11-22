<?php
namespace App\Domains\Delivery\Enums;

enum DeliveryStatus: string
{
    case ASSIGNED     = 'assigned';     // course affectée
    case PICKING      = 'picking';      // coursier arrivé au resto
    case IN_TRANSIT   = 'in_transit';   // en chemin
    case DELIVERED    = 'delivered';    // livrée
    case CANCELED     = 'canceled';     // annulée
}
