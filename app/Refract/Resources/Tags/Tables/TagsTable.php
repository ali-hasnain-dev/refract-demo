<?php

namespace App\Refract\Resources\Tags\Tables;

use Refract\Tables\Table;
use Refract\Columns\TextColumn;
use Refract\Columns\DateColumn;
use Refract\Tables\Actions\EditAction;
use Refract\Tables\Actions\DeleteAction;
use Refract\Tables\Actions\BulkActionGroup;
use Refract\Tables\Actions\DeleteBulkAction;

class TagsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->weight('semibold'),
                TextColumn::make('slug')->sortable(),
                TextColumn::make('color')->sortable(),
                DateColumn::make('created_at')->sortable()->since(),
            ])
            ->filtersLayout()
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
            ->heading('Tags');
    }
}
