<?php

namespace App\Refract\Resources\Users\Pages;

use App\Refract\Resources\Users\UserResource;
use Refract\Pages\ListPage;

class ListUsers extends ListPage
{
    protected static ?string $resource = UserResource::class;
}
