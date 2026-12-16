<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case Requested = 'REQUESTED';
    case PickedUp = 'PICKED_UP';
    case InTransit = 'IN_TRANSIT';
    case OutForDelivery = 'OUT_FOR_DELIVERY';
    case Delivered = 'DELIVERED';
    case Cancelled = 'CANCELLED';

    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Permintaan dibuat',
            self::PickedUp => 'Dijemput kurir',
            self::InTransit => 'Dalam perjalanan',
            self::OutForDelivery => 'Menuju penerima',
            self::Delivered => 'Diterima',
            self::Cancelled => 'Dibatalkan',
        };
    }

    public function tone(): string
    {
        return match ($this) {
            self::Requested => 'info',
            self::PickedUp => 'accent',
            self::InTransit => 'accent',
            self::OutForDelivery => 'warning',
            self::Delivered => 'success',
            self::Cancelled => 'muted',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Requested => 'Permintaan penjemputan paket diterima sistem pengiriman.',
            self::PickedUp => 'Paket telah dijemput dan dipindai di agen asal.',
            self::InTransit => 'Paket bergerak antar hub sortir menuju kota tujuan.',
            self::OutForDelivery => 'Paket sedang dibawa kurir ke alamat penerima.',
            self::Delivered => 'Paket diterima oleh penerima di alamat tujuan.',
            self::Cancelled => 'Permintaan pengiriman dibatalkan sebelum paket dijemput.',
        };
    }

    public function step(): int
    {
        return match ($this) {
            self::Requested => 1,
            self::PickedUp => 2,
            self::InTransit => 3,
            self::OutForDelivery => 4,
            self::Delivered => 5,
            self::Cancelled => 0,
        };
    }

    public function canAdvanceTo(self $next): bool
    {
        if ($this === self::Cancelled || $this === self::Delivered) {
            return false;
        }

        return $next->step() > $this->step() && $next !== self::Cancelled;
    }

    /**
     * @return array<int, self>
     */
    public static function journey(): array
    {
        return [self::Requested, self::PickedUp, self::InTransit, self::OutForDelivery, self::Delivered];
    }
}
