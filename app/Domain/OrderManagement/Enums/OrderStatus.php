<?php

namespace App\Domain\OrderManagement\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Shipped = 'shipped';
    case Delivered = 'delivered';

    public function canTransitionTo(self $new): bool
    {
        return match($this) {
            self::Pending => $new === self::Paid,
            self::Paid => $new === self::Shipped,
            self::Shipped => $new === self::Delivered,
            self::Delivered => false,
        };
    }

    public function label(): string
    {
        return match($this) {
            self::Pending => 'Pending',
            self::Paid => 'Paid',
            self::Shipped => 'Shipped',
            self::Delivered => 'Delivered',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::Pending => 'bg-yellow-100 text-yellow-700',
            self::Paid => 'bg-blue-100 text-blue-700',
            self::Shipped => 'bg-purple-100 text-purple-700',
            self::Delivered => 'bg-green-100 text-green-700',
        };
    }
}
