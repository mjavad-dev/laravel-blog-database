<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'author_name',
        'author_email',
        'content',
        'status',
        'likes',
    ];

    protected function casts(): array
    {
        return [
            'likes' => 'integer',
        ];
    }

    // ─── Relationships ───────────────────────────────────────────────────────

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Parent comment (for nested/reply threads). */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    /** Direct replies to this comment. */
    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }

    /** All nested replies (recursive). */
    public function allReplies(): HasMany
    {
        return $this->replies()->with('allReplies');
    }

    // ─── Scopes ──────────────────────────────────────────────────────────────

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /** Display name — authenticated user's name or provided guest name. */
    public function getDisplayNameAttribute(): string
    {
        return $this->user?->name ?? $this->author_name ?? 'Anonymous';
    }

    public function isGuest(): bool
    {
        return $this->user_id === null;
    }
}
