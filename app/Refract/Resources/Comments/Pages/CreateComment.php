<?php

namespace App\Refract\Resources\Comments\Pages;

use Refract\Pages\CreatePage;
use App\Refract\Resources\Comments\CommentResource;

class CreateComment extends CreatePage
{
    protected static ?string $resource = CommentResource::class;
}
