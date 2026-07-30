<?php

namespace App\Refract\Resources\Users\Pages;

use Refract\Pages\CreatePage;
use App\Refract\Resources\Users\UserResource;

class CreateUser extends CreatePage
{
    protected static ?string $resource = UserResource::class;
}
