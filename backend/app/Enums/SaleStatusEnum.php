<?php

declare(strict_types=1);

namespace App\Enums;

enum SaleStatusEnum: string
{
    case ACTIVE = 'ativa';
    case CANCELLED = 'cancelada';

    public function label(): string
    {
        return match($this) {
            self::ACTIVE    => 'Ativa',
            self::CANCELLED => 'Cancelada',
        };
    }

    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }
}
