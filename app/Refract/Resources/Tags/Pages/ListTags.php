<?php

namespace App\Refract\Resources\Tags\Pages;

use Refract\Pages\ListPage;
use App\Refract\Resources\Tags\TagResource;

class ListTags extends ListPage
{
    protected static ?string $resource = TagResource::class;
}
