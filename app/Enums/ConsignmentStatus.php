<?php

namespace App\Enums;

enum ConsignmentStatus: string
{
    case Booked = 'booked';
    case PickedUp = 'picked_up';
    case InTransit = 'in_transit';
    case AtHub = 'at_hub';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';
    case Rto = 'rto';
    case OnHold = 'on_hold';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Booked => 'Booked',
            self::PickedUp => 'Picked Up',
            self::InTransit => 'In Transit',
            self::AtHub => 'At Hub',
            self::OutForDelivery => 'Out for Delivery',
            self::Delivered => 'Delivered',
            self::Rto => 'RTO',
            self::OnHold => 'On Hold',
            self::Cancelled => 'Cancelled',
        };
    }

    public function step(): int
    {
        return match ($this) {
            self::Booked => 1,
            self::PickedUp => 2,
            self::InTransit, self::AtHub => 3,
            self::OutForDelivery => 4,
            self::Delivered => 5,
            self::Rto, self::OnHold, self::Cancelled => 0,
        };
    }
}
