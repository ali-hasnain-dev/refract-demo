<?php

namespace App\Refract\Resources\Posts;

use App\Models\Post;
use Refract\Resource;
use Refract\Tables\Table;
use App\Refract\Resources\Posts\Schemas\PostForm;
use App\Refract\Resources\Posts\Tables\PostsTable;

class PostResource extends Resource
{
    protected static string  $model          = Post::class;
    protected static ?string $navigationIcon = 'file-text';
    protected static string  $recordLabel    = 'Post';
    protected static array   $searchable     = ['title', 'slug'];

    public static function form(): array
    {
        return PostForm::fields();
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
    }
}
