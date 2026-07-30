<?php

namespace App\Refract\Resources\Categories\Pages;

use Refract\Pages\Actions\CreateAction;
use Refract\Pages\ListPage;
use App\Refract\Resources\Categories\CategoryResource;

class ListCategories extends ListPage
{
    protected static ?string $resource = CategoryResource::class;

    public static function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add New Category')
                ->color('primary'),
        ];
    }
}
