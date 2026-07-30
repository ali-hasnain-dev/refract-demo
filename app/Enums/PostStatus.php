<?php

namespace App\Enums;

use Refract\Support\Enums\HasColor;
use Refract\Support\Enums\HasDescription;
use Refract\Support\Enums\HasIcon;
use Refract\Support\Enums\HasLabel;

enum PostStatus: int implements HasLabel, HasColor, HasIcon, HasDescription
{
    case Draft     = 1;
    case Published = 2;
    case Archived  = 3;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Draft     => 'Draft',
            self::Published => 'Published',
            self::Archived  => 'Archived',
        };
    }

    public function getColor(): ?string
    {
        return match ($this) {
            self::Draft     => 'gray',
            self::Published => 'success',
            self::Archived  => 'warning',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Draft     => 'pencil',
            self::Published => 'check-circle',
            self::Archived  => 'archive',
        };
    }

    public function getDescription(): ?string
    {
        return match ($this) {
            self::Draft     => 'Not yet visible to the public.',
            self::Published => 'Live and visible to all readers.',
            self::Archived  => 'Hidden from listings but not deleted.',
        };
    }
}
