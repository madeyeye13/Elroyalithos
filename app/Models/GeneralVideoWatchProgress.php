<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GeneralVideoWatchProgress extends Model
{
    use HasFactory;

    protected $table = 'general_video_watch_progress';

    protected $fillable = [
        'user_id',
        'session_id',
        'course_video_id',
        'progress_percentage',
        'watch_time',
        'is_completed',
        'last_watched_at',
    ];

    protected $casts = [
        'progress_percentage' => 'decimal:2',
        'watch_time' => 'integer',
        'is_completed' => 'boolean',
        'last_watched_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(GeneralCourseVideo::class, 'course_video_id');
    }

    public function updateProgress(int $watchTime, float $percentage): void
    {
        $this->update([
            'watch_time' => $watchTime,
            'progress_percentage' => $percentage,
            'is_completed' => $percentage >= 95.0, // Consider completed at 95%
            'last_watched_at' => now(),
        ]);
    }
}