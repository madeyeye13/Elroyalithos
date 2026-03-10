<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;


class VideoWatchProgress extends Model
{
    use HasFactory;

    protected $table = 'video_watch_progress';

    protected $fillable = [
        'course_enrollment_id',
        'course_video_id',
        'progress_percentage',
        'watch_time',
        'is_completed',
        'last_watched_at',
    ];

    protected $casts = [
        'is_completed' => 'boolean',
        'progress_percentage' => 'decimal:2',
        'last_watched_at' => 'datetime',
    ];

    // Relationships
    public function enrollment()
    {
        return $this->belongsTo(CourseEnrollment::class, 'course_enrollment_id');
    }

    public function video()
    {
        return $this->belongsTo(CourseVideo::class, 'course_video_id');
    }

    // Helper methods
    public function updateProgress($watchTime)
    {
        $this->watch_time = $watchTime;
        $this->last_watched_at = now();
        
        // Mark as completed if watched 90% or more
        if ($this->video->duration > 0 && ($watchTime / $this->video->duration) >= 0.9) {
            $this->is_completed = true;
            $this->enrollment->markVideoAsWatched($this->course_video_id);
        }
        
        $this->save();
    }

    public function getProgressPercentageAttribute(): int
    {
        if ($this->video->duration <= 0) {
            return 0;
        }
        
        return min(100, round(($this->watch_time / $this->video->duration) * 100));
    }
}