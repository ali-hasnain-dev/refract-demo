<?php

namespace App\Refract\Resources\Posts\Schemas;

use App\Enums\PostStatus;
use App\Models\Category;
use Refract\Fields\ImageUpload;
use Refract\Fields\Text;
use Refract\Fields\Textarea;
use Refract\Fields\Select;
use Refract\Fields\Tags;
use Refract\Fields\KeyValue;
use Refract\Fields\Number;
use Refract\Fields\Toggle;
use Refract\Fields\Color;
use Refract\Fields\DatePicker;
use Refract\Fields\RichText;
use Refract\Layout\Section;

class PostForm
{
    public static function fields(): array
    {
        return [
            Section::make('Post Details')
                ->columns(2)
                ->schema([
                    ImageUpload::make('featured_image')
                        ->label('Featured Image')
                        ->disk('public')
                        ->directory('posts'),

                    Text::make('title')
                        ->required()
                        ->maxLength(255)
                        ->trim()
                        ->prefixIcon('file-text'),

                    Text::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->readOnly()
                        ->prefixIcon('link')
                        ->copyable(message: 'Slug copied!')
                        ->hint('Auto-generated from title.'),

                    Select::make('status')
                        ->options(PostStatus::class)
                        ->native(false)
                        ->searchable()
                        ->clearable()
                        ->required()
                        ->prefixIcon('zap'),

                    Select::make('category_id')
                        ->label('Category')
                        ->options(Category::pluck('name', 'id')->toArray())
                        ->native(false)
                        ->searchable()
                        ->clearable()
                        ->prefixIcon('tag'),

                    Textarea::make('excerpt')
                        ->rows(3)
                        ->maxLength(300)
                        ->trim()
                        ->hint('A short summary shown in listings.'),

                    RichText::make('content')
                        ->minHeight(300)
                        ->toolbarButtons(['bold', 'italic', 'h2', 'h3', 'ul', 'ol', 'link', 'blockquote']),

                    Tags::make('tags')
                        ->suggestions(['laravel', 'php', 'react', 'inertia', 'tutorial'])
                        ->maxTags(8)
                        ->splitKeys(['Enter', ',', 'Tab']),

                    KeyValue::make('meta')
                        ->keyLabel('Meta Field')
                        ->valueLabel('Content')
                        ->addable()
                        ->deletable(),

                    Number::make('view_count')
                        ->min(0),

                    Number::make('rating')
                        ->min(0)
                        ->max(10),

                    Toggle::make('is_featured')->label('Featured'),
                    Toggle::make('is_pinned')->label('Pinned'),

                    Color::make('brand_color')
                        ->rgba()
                        ->hint('Used for post header gradient.'),

                    DatePicker::make('published_at')
                        ->time()
                        ->prefixIcon('calendar')
                        ->hint('Leave blank to save as draft.'),
                ]),
        ];
    }
}
