<?php

namespace App\Refract\Resources\Settings\Schemas;

use Refract\Fields\Text;
use Refract\Fields\Toggle;
use Refract\Layout\Section;

class SettingsForm
{
    public static function fields(): array
    {
        return [
            Section::make('Site Settings')
                ->columns(2)
                ->schema([
                    Text::make('site_name')->required()->maxLength(255),
                    Text::make('tagline')->maxLength(255),
                    Toggle::make('maintenance_mode')
                        ->hint('Show a maintenance page to visitors while enabled.'),
                ]),
        ];
    }
}
