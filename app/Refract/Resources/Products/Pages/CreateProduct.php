<?php

namespace App\Refract\Resources\Products\Pages;

use Refract\Pages\CreatePage;
use App\Refract\Resources\Products\ProductResource;

class CreateProduct extends CreatePage
{
    protected static ?string $resource = ProductResource::class;

    // Default inherited from CreatePage: no header actions (create form is the action).
    // Override to add buttons:
    //
    // public static function getHeaderActions(): array
    // {
    //     return [];
    // }
}
