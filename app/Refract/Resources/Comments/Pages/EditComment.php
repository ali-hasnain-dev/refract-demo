<?php

namespace App\Refract\Resources\Comments\Pages;

use Refract\Pages\EditPage;
use App\Refract\Resources\Comments\CommentResource;

class EditComment extends EditPage
{
    protected static ?string $resource = CommentResource::class;
}
