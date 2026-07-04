<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'user_id',
        'category_id',
        'status',
        'views',
        'reading_time',
        'is_featured',
        'allow_comments',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_featured'    => 'boolean',
            'allow_comments' => 'boolean',
            'published_at'   => 'datetime',
            'views'          => 'integer',
            'reading_time'   => 'integer',
        ];
    }

    // ─── Model Events ────────────────────────────────────────────────────────

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            // Recompute reading_time whenever content changes.
            if ($post->isDirty('content') && $post->content) {
                $words = str_word_count(strip_tags($post->content));
                $post->reading_time = (int) ceil($words / 200);
            }
        });
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class)->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('status', 'approved');
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeForCategory(Builder $query, int|Category $category): Builder
    {
        $id = $category instanceof Category ? $category->id : $category;

        return $query->where('category_id', $id);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && $this->published_at !== null
            && $this->published_at->isPast();
    }

    public function incrementViews(): void
    {
        // Use increment() to avoid race conditions on concurrent requests.
        $this->increment('views');
    }
}
