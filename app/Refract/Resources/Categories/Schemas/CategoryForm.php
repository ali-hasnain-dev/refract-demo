<?php

namespace App\Refract\Resources\Categories\Schemas;

use Refract\Fields\Text;
use Refract\Fields\Textarea;
use Refract\Fields\Select;
use Refract\Fields\Toggle;
use Refract\Fields\Number;
use Refract\Layout\Section;

class CategoryForm
{
    public static function fields(): array
    {
        return [
            Section::make('Category Details')
                ->description('Basic information about this category.')
                ->columns(2)
                ->schema([
                    Text::make('name')
                        ->required()
                        ->minLength(2)
                        ->maxLength(80)
                        ->trim()
                        ->placeholder('e.g. Technology'),

                    Text::make('slug')
                        ->required()
                        ->readOnly()
                        ->prefixIcon('link')
                        ->copyable(message: 'Slug copied!')
                        ->hint('Auto-generated from name.'),

                    Select::make('color')
                        ->label('Theme Color')
                        ->options([
                            '#7c3aed' => 'Violet',
                            '#2563eb' => 'Blue',
                            '#16a34a' => 'Green',
                            '#d97706' => 'Amber',
                            '#dc2626' => 'Red',
                            '#0891b2' => 'Cyan',
                        ])
                        ->native(false)
                        ->searchable()
                        ->clearable()
                        ->prefixIcon('palette'),

                    Number::make('sort_order')
                        ->label('Sort Order')
                        ->min(0)
                        ->max(999)
                        ->default(0),

                    Toggle::make('is_active')
                        ->label('Active')
                        ->onColor('success')
                        ->offColor('danger')
                        ->onLabel('Active')
                        ->offLabel('Inactive'),
                ]),

            Section::make('Description')
                ->schema([
                    Textarea::make('description')
                        ->placeholder('Brief description of this category…')
                        ->rows(4)
                        ->maxLength(500),
                ]),
        ];
    }
}
