<?php

namespace App\Refract\Resources\Users\Pages;

use Refract\Pages\EditPage;
use App\Refract\Resources\Users\UserResource;

class EditUser extends EditPage
{
    protected static ?string $resource = UserResource::class;
}
