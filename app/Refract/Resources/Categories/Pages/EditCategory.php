<?php

namespace App\Refract\Resources\Categories\Pages;

use Refract\Pages\EditPage;
use App\Refract\Resources\Categories\CategoryResource;

class EditCategory extends EditPage
{
    protected static ?string $resource = CategoryResource::class;
}
