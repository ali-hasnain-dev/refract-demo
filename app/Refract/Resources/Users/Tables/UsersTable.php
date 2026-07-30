<?php

namespace App\Refract\Resources\Users\Tables;

use Refract\Columns\DateColumn;
use Refract\Columns\TextColumn;
use Refract\Tables\Table;
use Refract\Tables\Actions\EditAction;
use Refract\Tables\Actions\DeleteAction;
use Refract\Tables\Actions\BulkActionGroup;
use Refract\Tables\Actions\DeleteBulkAction;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->sortable()->weight('semibold'),
                TextColumn::make('email')->sortable()->copyable(),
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
            ->heading('Users')
            ->pagination(false)
            ->deferLoading();
    }
}
