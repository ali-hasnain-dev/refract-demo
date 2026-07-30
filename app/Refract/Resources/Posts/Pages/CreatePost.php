<?php

namespace App\Refract\Resources\Posts\Pages;

use Refract\Pages\CreatePage;
use App\Refract\Resources\Posts\PostResource;

class CreatePost extends CreatePage
{
    protected static ?string $resource = PostResource::class;
}
