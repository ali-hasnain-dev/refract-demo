<?php

namespace App\Refract\Resources\Comments\Schemas;

use App\Enums\CommentStatus;
use App\Models\Post;
use Refract\Fields\Relations\BelongsTo;
use Refract\Fields\Select;
use Refract\Fields\Text;
use Refract\Fields\Email;
use Refract\Fields\Textarea;
use Refract\Fields\Toggle;
use Refract\Layout\Section;

class CommentForm
{
    public static function fields(): array
    {
        return [
            Section::make('Comment Details')
                ->columns(2)
                ->schema([
                    BelongsTo::make('post_id')
                        ->model(Post::class)
                        ->labelColumn('title')
                        ->label('Post')
                        ->preload(100),

                    Text::make('author_name')
                        ->maxLength(255)
                        ->prefixIcon('user')
                        ->trim(),

                    Email::make('author_email')
                        ->required()
                        ->prefixIcon('mail'),

                    Select::make('status')
                        ->options(CommentStatus::class)
                        ->native(false)
                        ->searchable()
                        ->clearable()
                        ->required()
                        ->prefixIcon('shield'),

                    Toggle::make('is_pinned')
                        ->label('Pin this comment')
                        ->onColor('warning')
                        ->onLabel('Pinned')
                        ->offLabel('Not pinned'),

                    Textarea::make('body')
                        ->rows(4)
                        ->required(),
                ]),
        ];
    }
}
