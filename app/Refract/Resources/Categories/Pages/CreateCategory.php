<?php

namespace App\Refract\Resources\Categories\Pages;

use Refract\Pages\CreatePage;
use App\Refract\Resources\Categories\CategoryResource;

class CreateCategory extends CreatePage
{
    protected static ?string $resource = CategoryResource::class;
}
