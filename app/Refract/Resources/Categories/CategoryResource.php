<?php

namespace App\Refract\Resources\Categories;

use App\Models\Category;
use Refract\Resource;
use Refract\Tables\Table;
use App\Refract\Resources\Categories\Schemas\CategoryForm;
use App\Refract\Resources\Categories\Tables\CategoriesTable;

class CategoryResource extends Resource
{
    protected static string  $model           = Category::class;
    protected static ?string $navigationIcon  = 'archive';
    protected static string  $recordLabel     = 'Category';
    protected static ?string $navigationGroup = 'Blog';
    protected static int     $navigationSort  = 2;
    protected static array   $searchable      = ['name', 'slug'];

    public static function form(): array
    {
        return CategoryForm::fields();
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
    }

    public static function getNavigationBadge(): string|int|null
    {
        return Category::where('is_active', true)->count() ?: null;
    }
}
