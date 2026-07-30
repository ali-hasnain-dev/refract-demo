<?php

namespace App\Refract\Resources\Posts\Pages;

use Refract\Pages\ListPage;
use App\Refract\Resources\Posts\PostResource;
use App\Refract\Widgets\PostsOverviewWidget;

class ListPosts extends ListPage
{
    protected static ?string $resource = PostResource::class;

    public static function getHeaderWidgets(): array
    {
        return [
            PostsOverviewWidget::make()->columnSpan(4),
        ];
    }
}
