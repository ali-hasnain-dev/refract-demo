<?php

namespace App\Refract\Resources\Tags\Pages;

use Refract\Pages\CreatePage;
use App\Refract\Resources\Tags\TagResource;

class CreateTag extends CreatePage
{
    protected static ?string $resource = TagResource::class;
}
