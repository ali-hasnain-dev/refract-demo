<?php

namespace App\Refract\Resources\Tags;

use App\Models\Tag;
use Refract\Resource;
use Refract\Tables\Table;
use App\Refract\Resources\Tags\Schemas\TagForm;
use App\Refract\Resources\Tags\Tables\TagsTable;

class TagResource extends Resource
{
    protected static string  $model                = Tag::class;
    protected static ?string $navigationIcon        = 'archive';
    protected static string  $recordLabel           = 'Tag';
    protected static ?string $recordTitleAttribute  = 'name';
    protected static array   $searchable            = ['name', 'slug'];

    public static function form(): array
    {
        return TagForm::fields();
    }

    public static function table(Table $table): Table
    {
        return TagsTable::configure($table);
    }
}
