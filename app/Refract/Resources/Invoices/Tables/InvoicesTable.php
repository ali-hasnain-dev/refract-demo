<?php

namespace App\Refract\Resources\Invoices\Tables;

use Refract\Tables\Table;
use Refract\Columns\TextColumn;
use Refract\Columns\DateColumn;
use Refract\Tables\Actions\EditAction;
use Refract\Tables\Actions\DeleteAction;
use Refract\Tables\Actions\BulkActionGroup;
use Refract\Tables\Actions\DeleteBulkAction;

class InvoicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('number')->sortable()->weight('semibold'),
                TextColumn::make('customer_name')->sortable(),
                TextColumn::make('customer_email')->sortable()->copyable(),
                TextColumn::make('amount')->sortable()->align('right'),
                TextColumn::make('status')->sortable(),
                DateColumn::make('due_date')->sortable(),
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
            ->heading('Invoices');
    }
}
