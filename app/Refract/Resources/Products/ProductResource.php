<?php

namespace App\Refract\Resources\Products;

use App\Models\Product;
use Refract\Resource;
use Refract\Tables\Table;
use Refract\Columns\TextColumn;
use Refract\Columns\BooleanColumn;
use Refract\Columns\DateColumn;
use Refract\Tables\Actions\EditAction;
use Refract\Tables\Actions\DeleteAction;
use Refract\Tables\Actions\BulkActionGroup;
use Refract\Tables\Actions\DeleteBulkAction;
use Refract\Fields\Text;
use Refract\Fields\Textarea;
use Refract\Fields\Number;
use Refract\Fields\Toggle;
use Refract\Fields\DatePicker;

class ProductResource extends Resource
{
    protected static string  $model           = Product::class;
    protected static ?string $navigationIcon  = 'package';
    protected static string  $navigationLabel = 'Products';
    protected static string  $recordLabel     = 'Product';
    protected static array   $searchable      = ['name', 'sku'];

    /**
     * Demonstrates:
     * - Flat form (no layout sections) → rendered without Card wrapper
     * - Client-side required/min/max validation
     * - ->native(false) custom JS date picker
     */
    public static function form(): array
    {
        return [
            Text::make('name')
                ->required()
                ->minLength(2)
                ->maxLength(150)
                ->trim()
                ->prefixIcon('package'),

            Text::make('sku')
                ->label('SKU')
                ->maxLength(50)
                ->trim()
                ->prefixIcon('hash')
                ->hint('Unique product identifier. Leave blank to auto-generate.'),

            Textarea::make('description')
                ->rows(3)
                ->maxLength(1000),

            Number::make('price')
                ->required()
                ->min(0),

            Number::make('stock')
                ->required()
                ->min(0)
                ->default(0),

            Toggle::make('is_available')
                ->label('Available for purchase')
                ->onColor('success')
                ->offColor('danger')
                ->default(true),

            // Demonstrates ->native(false) custom JS calendar picker
            DatePicker::make('launch_date')
                ->label('Launch Date')
                ->native(false)
                ->prefixIcon('calendar')
                ->hint('Leave blank if not yet scheduled.'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->weight('semibold'),
                TextColumn::make('sku')->label('SKU')->sortable(),
                TextColumn::make('price')->sortable()->align('right')->prefix('$'),
                TextColumn::make('stock')->sortable()->align('right'),
                BooleanColumn::make('is_available')->label('Available'),
                DateColumn::make('launch_date')->sortable(),
                DateColumn::make('created_at')->sortable()->since(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->heading('Products');
    }
}
