<?php

namespace App\Refract\Resources\Comments\Tables;

use App\Enums\CommentStatus;
use Refract\Columns\BooleanColumn;
use Refract\Columns\DateColumn;
use Refract\Columns\TextColumn;
use Refract\Tables\Filters\SelectFilter;
use Refract\Tables\Table;
use Refract\Tables\Actions\EditAction;
use Refract\Tables\Actions\DeleteAction;
use Refract\Tables\Actions\BulkActionGroup;
use Refract\Tables\Actions\DeleteBulkAction;

class CommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('author_name')->sortable()->weight('semibold'),
                TextColumn::make('author_email')->sortable()->copyable(),
                // Badge-type TextColumn with enum: labels, colors, and icons from CommentStatus
                TextColumn::badge('status')->enum(CommentStatus::class)->sortable(),
                BooleanColumn::make('is_pinned')->label('Is Pinned'),
                DateColumn::make('created_at')->sortable()->since(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(CommentStatus::class)
                    ->label('Status'),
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
            ->defaultSort('created_at', 'desc');
    }
}
