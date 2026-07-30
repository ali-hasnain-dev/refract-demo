<?php

namespace App\Refract\Resources\Products\Pages;

use App\Refract\Resources\Products\ProductResource;
use Refract\Pages\ListPage;

class ListProducts extends ListPage
{
    protected static ?string $resource = ProductResource::class;

    // Default inherited from ListPage: shows a "New" create button.
    // Override here to customise:
    //
    // public static function getHeaderActions(): array
    // {
    //     return [
    //         CreateAction::make(),
    //     ];
    // }
}
