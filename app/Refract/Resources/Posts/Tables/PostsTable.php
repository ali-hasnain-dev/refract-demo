<?php

namespace App\Refract\Resources\Posts\Tables;

use App\Enums\PostStatus;
use Refract\Columns\BooleanColumn;
use Refract\Columns\DateColumn;
use Refract\Columns\ImageColumn;
use Refract\Columns\TextColumn;
use Refract\Tables\Filters\SelectFilter;
use Refract\Tables\Table;
use Refract\Tables\Actions\EditAction;
use Refract\Tables\Actions\DeleteAction;
use Refract\Tables\Actions\BulkActionGroup;
use Refract\Tables\Actions\DeleteBulkAction;

class PostsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('featured_image')->label('Image')->size('3rem'),
                TextColumn::make('title')->sortable()->weight('semibold'),
                TextColumn::make('category.name')->label('Category')->sortable()->searchable(),

                // Badge-type TextColumn with enum: labels, colors, and filter options auto-populated
                TextColumn::badge('status')->enum(PostStatus::class)->sortable(),

                TextColumn::badge('view_count')->sortable()->align('right'),
                TextColumn::make('rating')->sortable()->align('right'),
                BooleanColumn::make('is_featured')->label('Featured'),
                BooleanColumn::make('is_pinned')->label('Pinned'),
                DateColumn::make('published_at')->sortable()->since(),
                DateColumn::make('created_at')->sortable()->since(),
            ])
            ->filters([
                // SelectFilter with enum: options auto-populated from PostStatus labels
                SelectFilter::make('status')
                    ->options(PostStatus::class)
                    ->searchable()
                    ->withoutDescriptions(),
                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->multiple()
                    ->searchable(),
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
            ->heading('Posts');
    }
}
