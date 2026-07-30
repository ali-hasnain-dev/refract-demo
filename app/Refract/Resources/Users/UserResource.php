<?php

namespace App\Refract\Resources\Users;

use App\Models\User;
use Refract\Resource;
use Refract\Tables\Table;
use App\Refract\Resources\Users\Schemas\UserForm;
use App\Refract\Resources\Users\Tables\UsersTable;

class UserResource extends Resource
{
    protected static string  $model          = User::class;
    protected static ?string $navigationIcon = 'users';
    protected static string  $recordLabel    = 'User';
    protected static array   $searchable     = ['name', 'email'];

    public static function form(): array
    {
        return UserForm::fields();
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }
}
