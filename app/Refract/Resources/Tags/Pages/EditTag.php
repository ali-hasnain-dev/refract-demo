<?php

namespace App\Refract\Resources\Tags\Pages;

use Refract\Pages\EditPage;
use App\Refract\Resources\Tags\TagResource;

class EditTag extends EditPage
{
    protected static ?string $resource = TagResource::class;
}
