<?php

namespace App\Refract\Resources\Tags\Schemas;

use Refract\Fields\Text;
use Refract\Fields\Color;
use Refract\Layout\Section;

class TagForm
{
    public static function fields(): array
    {
        return [
            Section::make('Tag Details')
                ->columns(2)
                ->schema([
                    Text::make('name')->required()->maxLength(255),
                    Text::make('slug')->required()->maxLength(255),
                    Color::make('color'),
                ]),
        ];
    }
}
