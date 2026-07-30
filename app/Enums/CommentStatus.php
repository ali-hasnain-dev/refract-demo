<?php

namespace App\Enums;

use Refract\Support\Enums\HasColor;
use Refract\Support\Enums\HasDescription;
use Refract\Support\Enums\HasIcon;
use Refract\Support\Enums\HasLabel;

enum CommentStatus: string implements HasLabel, HasColor, HasIcon, HasDescription
{
    case Pending  = 'pending';
    case Approved = 'approved';
    case Spam     = 'spam';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Pending  => 'Pending',
            self::Approved => 'Approved',
            self::Spam     => 'Spam',
        };
    }

    public function getColor(): ?string
    {
        return match ($this) {
            self::Pending  => 'warning',
            self::Approved => 'success',
            self::Spam     => 'danger',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Pending  => 'clock',
            self::Approved => 'check-circle',
            self::Spam     => 'shield-x',
        };
    }

    public function getDescription(): ?string
    {
        return match ($this) {
            self::Pending  => 'Awaiting moderation.',
            self::Approved => 'Visible on the post.',
            self::Spam     => 'Flagged as spam and hidden.',
        };
    }
}
