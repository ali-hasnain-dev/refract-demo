<?php

namespace App\Refract\Resources\Comments;

use App\Models\Comment;
use Refract\Resource;
use Refract\Tables\Table;
use App\Refract\Resources\Posts\PostResource;
use Refract\Resources\ParentResourceRegistration;
use App\Refract\Resources\Comments\Schemas\CommentForm;
use App\Refract\Resources\Comments\Tables\CommentsTable;

class CommentResource extends Resource
{
    protected static string  $model          = Comment::class;
    protected static ?string $navigationIcon = 'mail';
    protected static string  $recordLabel    = 'Comment';
    protected static array   $searchable     = ['author_name', 'author_email'];

    public static function form(): array
    {
        return CommentForm::fields();
    }

    public static function table(Table $table): Table
    {
        return CommentsTable::configure($table);
    }

    /**
     * Nested Resource demo: comments are scoped beneath their parent post
     * instead of getting their own top-level nav entry — reached at
     * /admin/posts/{post}/comments. relationship()/inverseRelationship()
     * resolve by convention (Post::comments(), Comment::post()), so no
     * explicit call is needed.
     */
    public static function getParentResourceRegistration(): ?ParentResourceRegistration
    {
        return ParentResourceRegistration::make(PostResource::class);
    }
}
