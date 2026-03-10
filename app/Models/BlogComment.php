<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'blog_post_id', 'user_id', 'parent_id',
        'author_name', 'author_email', 'author_website', 'content',
        'status', 'ip_address', 'user_agent'
    ];

    protected $casts = [
        'blog_post_id' => 'integer',
        'user_id' => 'integer',
        'parent_id' => 'integer',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class, 'blog_post_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(BlogComment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'parent_id')
                    ->where('status', 'approved')
                    ->orderBy('created_at', 'asc');
    }

    public function allReplies(): HasMany
    {
        return $this->hasMany(BlogComment::class, 'parent_id')
                    ->orderBy('created_at', 'asc');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', 'approved');
    }

    public function scopeTopLevel(Builder $query): Builder
    {
        return $query->whereNull('parent_id');
    }

    public function isFromAdmin(): bool
    {
        // Check if user exists and has admin privileges
        if (!$this->user_id || !$this->user) {
            return str_contains(strtolower($this->author_name ?? ''), 'admin');
        }

        // Check various admin indicators
        return $this->user->is_admin === true || 
               $this->user->is_admin === 1 ||
               (method_exists($this->user, 'hasRole') && $this->user->hasRole('admin')) ||
               str_contains(strtolower($this->author_name ?? ''), 'admin');
    }

    public function isAuthorReply(): bool
    {
        if (!$this->parent || !$this->post) {
            return false;
        }
        
        // Check if this comment's user is the same as the blog post's author
        return $this->user_id && $this->user_id === $this->post->user_id;
    }

    public function getDisplayNameAttribute(): string
    {
        // Get clean name without any existing badges
        $cleanName = $this->clean_author_name;
        
        // Add appropriate badge
        if ($this->isFromAdmin()) {
            return $cleanName . ' (Admin)';
        }
        
        if ($this->isAuthorReply()) {
            return $cleanName . ' (Author)';
        }
        
        return $cleanName;
    }

    public function getCleanAuthorNameAttribute(): string
    {
        // Remove any existing badges from the author name
        return trim(preg_replace('/\s*\((Admin|Author)\)\s*/', '', $this->author_name ?? ''));
    }

    /**
     * Boot method to handle comment count updates
     */
    protected static function boot()
    {
        parent::boot();
        
        // Temporarily disable automatic counting to debug
        // We'll handle it manually in the controller
        
        /*
        // When a comment is created, increment the count if it's approved
        static::created(function ($comment) {
            if ($comment->status === 'approved') {
                $comment->post()->increment('comments_count');
            }
        });
        
        // When a comment is updated, handle count changes
        static::updated(function ($comment) {
            if ($comment->isDirty('status')) {
                $oldStatus = $comment->getOriginal('status');
                $newStatus = $comment->status;
                
                // If status changed from non-approved to approved, increment
                if ($oldStatus !== 'approved' && $newStatus === 'approved') {
                    $comment->post()->increment('comments_count');
                }
                // If status changed from approved to non-approved, decrement
                elseif ($oldStatus === 'approved' && $newStatus !== 'approved') {
                    $comment->post()->decrement('comments_count');
                }
            }
        });
        
        // When a comment is deleted, decrement the count if it was approved
        static::deleted(function ($comment) {
            if ($comment->status === 'approved') {
                $comment->post()->decrement('comments_count');
            }
        });
        */
    }
}