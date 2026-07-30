<?php

namespace App\Refract\Resources\Comments\Pages;

use Refract\Pages\ListPage;
use App\Refract\Resources\Comments\CommentResource;

class ListComments extends ListPage
{
    protected static ?string $resource = CommentResource::class;
}
