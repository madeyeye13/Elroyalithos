<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogPostView extends Model
{
    use HasFactory;

    // Disable Laravel's automatic timestamps
    public $timestamps = false;

    protected $fillable = [
        'blog_post_id', 'ip_address', 'user_agent', 'referrer',
        'utm_parameters', 'session_duration', 'viewed_at'
    ];

    protected $casts = [
        'blog_post_id' => 'integer',
        'utm_parameters' => 'array',
        'session_duration' => 'integer',
        'viewed_at' => 'datetime',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class, 'blog_post_id');
    }
}