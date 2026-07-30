<?php

namespace App\Models;

use App\Enums\PostStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'body', 'status',
        'category_id', 'tags', 'meta', 'blocks', 'view_count', 'rating',
        'is_featured', 'is_pinned', 'featured_image', 'brand_color', 'published_at',
    ];

    protected $casts = [
        'status'       => PostStatus::class,
        'tags'         => 'array',
        'meta'         => 'array',
        'blocks'       => 'array',
        'is_featured'  => 'boolean',
        'is_pinned'    => 'boolean',
        'published_at' => 'datetime',
        'view_count'   => 'integer',
        'rating'       => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }
}
