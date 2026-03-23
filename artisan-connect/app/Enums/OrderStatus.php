<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Draft = 'draft';
    case Placed = 'placed';
    case Confirmed = 'confirmed';
    case Delivered = 'delivered';
    case Canceled = 'canceled';
}

