<?php

namespace App\Refract\Resources\Categories\Tables;

use Refract\Tables\Table;
use Refract\Columns\TextColumn;
use Refract\Columns\BooleanColumn;
use Refract\Columns\DateColumn;
use Refract\Tables\Filters\TernaryFilter;
use Refract\Tables\Filters\Filter;
use Refract\Tables\Actions\EditAction;
use Refract\Tables\Actions\DeleteAction;
use Refract\Tables\Actions\BulkActionGroup;
use Refract\Tables\Actions\DeleteBulkAction;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->sortable()
                    ->weight('semibold')
                    ->copyable(),

                TextColumn::make('slug')
                    ->sortable()
                    ->color('gray'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->align('center'),

                BooleanColumn::make('is_active')
                    ->label('Active')
                    ->trueColor('success')
                    ->falseColor('danger'),

                DateColumn::make('created_at')
                    ->label('Created')
                    ->sortable()
                    ->since(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive')
                    ->placeholder('All'),

                Filter::make('has_posts')
                    ->label('Has posts')
                    ->query(fn ($q) => $q->has('posts')),
            ])
            ->filtersFormColumns(2)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ])
            ->defaultSort('sort_order', 'asc')
            ->heading('Categories')
            ->description('Organise your blog content into categories.')
            ->emptyState('No categories yet', 'Create your first category to get started.');
    }
}
