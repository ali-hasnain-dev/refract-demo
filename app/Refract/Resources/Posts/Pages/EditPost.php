<?php

namespace App\Refract\Resources\Posts\Pages;

use Refract\Pages\EditPage;
use App\Refract\Resources\Posts\PostResource;

class EditPost extends EditPage
{
    protected static ?string $resource = PostResource::class;
}
