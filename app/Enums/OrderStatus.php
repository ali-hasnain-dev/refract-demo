<?php

namespace App\Enums;

use Refract\Support\Enums\HasColor;
use Refract\Support\Enums\HasDescription;
use Refract\Support\Enums\HasIcon;
use Refract\Support\Enums\HasLabel;

enum OrderStatus: string implements HasLabel, HasColor, HasIcon, HasDescription
{
    case Pending    = 'pending';
    case Processing = 'processing';
    case Completed  = 'completed';
    case Cancelled  = 'cancelled';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Pending    => 'Pending',
            self::Processing => 'Processing',
            self::Completed  => 'Completed',
            self::Cancelled  => 'Cancelled',
        };
    }

    public function getColor(): ?string
    {
        return match ($this) {
            self::Pending    => 'gray',
            self::Processing => 'info',
            self::Completed  => 'success',
            self::Cancelled  => 'danger',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Pending    => 'clock',
            self::Processing => 'loader',
            self::Completed  => 'check-circle',
            self::Cancelled  => 'x-circle',
        };
    }

    public function getDescription(): ?string
    {
        return match ($this) {
            self::Pending    => 'Order received, awaiting payment confirmation.',
            self::Processing => 'Payment confirmed, order is being prepared.',
            self::Completed  => 'Order has been delivered successfully.',
            self::Cancelled  => 'Order was cancelled.',
        };
    }
}
