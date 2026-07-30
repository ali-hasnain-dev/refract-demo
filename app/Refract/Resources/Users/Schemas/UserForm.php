<?php

namespace App\Refract\Resources\Users\Schemas;

use Refract\Fields\Text;
use Refract\Fields\Email;
use Refract\Fields\Password;

class UserForm
{
    public static function fields(): array
    {
        return [
            Text::make('name')
                ->required()
                ->minLength(2)
                ->maxLength(255)
                ->trim()
                ->prefixIcon('user')
                ->validationMessages([
                    'required' => 'Please enter a full name.',
                    'min'      => 'Name must be at least 2 characters.',
                ]),

            Email::make('email')
                ->required()
                ->unique('users', 'email')
                ->prefixIcon('mail')
                ->validationMessages([
                    'required' => 'Email address is required.',
                    'email'    => 'Please enter a valid email address.',
                    'unique'   => 'This email is already registered.',
                ]),

            Password::make('password')
                ->minLength(8)
                ->prefixIcon('lock')
                ->revealable()
                ->hint('Leave blank to keep current password.'),
        ];
    }
}
