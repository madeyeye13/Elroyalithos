<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsletterCampaign extends Model
{
    protected $fillable = [
        'subject', 'content', 'blog_post_id', 'daily_limit', 'send_hour', 'starts_on',
        'status', 'total_recipients', 'sent_count', 'failed_count', 'last_sent_at', 'completed_at',
    ];

    protected $casts = [
        'starts_on' => 'date',
        'last_sent_at' => 'datetime',
        'completed_at' => 'datetime',
        'daily_limit' => 'integer',
        'send_hour' => 'integer',
        'total_recipients' => 'integer',
        'sent_count' => 'integer',
        'failed_count' => 'integer',
    ];

    public function recipients(): HasMany
    {
        return $this->hasMany(NewsletterCampaignRecipient::class);
    }

    public function blogPost(): BelongsTo
    {
        return $this->belongsTo(BlogPost::class);
    }

    public function getPendingCountAttribute(): int
    {
        return $this->recipients()->where('status', 'pending')->count();
    }

    /** Estimated number of sending days still needed. */
    public function getDaysRemainingAttribute(): int
    {
        $pending = $this->pending_count;

        return $this->daily_limit > 0 ? (int) ceil($pending / $this->daily_limit) : 0;
    }
}
