<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class CourseEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'e_course_id',
        'user_id',
        'paid_amount',
        'full_name',
        'email',
        'phone',
        'bio',
        'payment_verified_at',
        'paid_currency',
        'payment_status',
        'payment_reference',
        'enrolled_at',
        'completed_at',
        'progress_percentage',
        'current_progress',
        'watched_videos',
        'downloaded_resources',
    ];

    protected $casts = [
        'paid_amount' => 'decimal:2',
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'payment_verified_at' => 'datetime',
        'watched_videos' => 'array',
        'downloaded_resources' => 'array',
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(ECourse::class, 'e_course_id');
    }

    // Add this alias for backward compatibility
    public function eCourse()
    {
        return $this->belongsTo(ECourse::class, 'e_course_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function videoProgress(): HasMany
    {
        return $this->hasMany(VideoWatchProgress::class);
    }

    // Helper methods
    public function markVideoAsWatched($videoId)
    {
        $watchedVideos = $this->watched_videos ?? [];
        if (!in_array($videoId, $watchedVideos)) {
            $watchedVideos[] = $videoId;
            $this->watched_videos = $watchedVideos;
            $this->calculateProgress();
            $this->save();
        }
    }

    public function markResourceAsDownloaded($resourceId)
    {
        $downloadedResources = $this->downloaded_resources ?? [];
        if (!in_array($resourceId, $downloadedResources)) {
            $downloadedResources[] = $resourceId;
            $this->downloaded_resources = $downloadedResources;
            $this->save();
        }
    }

    public function calculateProgress()
    {
        // Get all active videos for this course
        $courseVideos = $this->course->modules()
            ->with(['videos' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get()
            ->pluck('videos')
            ->flatten();

        $totalVideos = $courseVideos->count();

        if ($totalVideos > 0) {
            // Get video progress for this enrollment
            $videoProgressData = $this->videoProgress()
                ->whereIn('course_video_id', $courseVideos->pluck('id'))
                ->get();

            // Calculate average progress across all videos
            $totalProgress = 0;
            foreach ($courseVideos as $video) {
                $progress = $videoProgressData->where('course_video_id', $video->id)->first();
                if ($progress) {
                    // Use the actual watch progress percentage
                    $totalProgress += $progress->progress_percentage;
                } else {
                    // Video not started, contributes 0%
                    $totalProgress += 0;
                }
            }

            // Calculate overall progress percentage
            $this->progress_percentage = min(100, round($totalProgress / $totalVideos));
            
            // Mark as completed if 100% progress and not already completed
            if ($this->progress_percentage >= 100 && !$this->completed_at) {
                $this->completed_at = now();
            }
        } else {
            // If no videos, set progress to 0
            $this->progress_percentage = 0;
        }
        
        $this->save();
    }

    // Alternative method to get real-time progress without saving to database
    public function getCurrentProgress()
    {
        // Get all active videos for this course
        $courseVideos = $this->course->modules()
            ->with(['videos' => function ($query) {
                $query->where('is_active', true);
            }])
            ->get()
            ->pluck('videos')
            ->flatten();

        $totalVideos = $courseVideos->count();

        if ($totalVideos > 0) {
            // Get video progress for this enrollment
            $videoProgressData = $this->videoProgress()
                ->whereIn('course_video_id', $courseVideos->pluck('id'))
                ->get();

            // Calculate average progress across all videos
            $totalProgress = 0;
            foreach ($courseVideos as $video) {
                $progress = $videoProgressData->where('course_video_id', $video->id)->first();
                if ($progress) {
                    // Use the actual watch progress percentage
                    $totalProgress += $progress->progress_percentage;
                } else {
                    // Video not started, contributes 0%
                    $totalProgress += 0;
                }
            }

            // Calculate overall progress percentage
            return min(100, round($totalProgress / $totalVideos));
        }

        return 0;
    }

    public function isCompleted(): bool
    {
        return !is_null($this->completed_at) || $this->getCurrentProgress() >= 100;
    }

    // Get formatted paid amount
    public function getFormattedPaidAmountAttribute(): string
    {
        $symbol = ECourse::CURRENCY_SYMBOLS[$this->paid_currency] ?? $this->paid_currency;
        return $symbol . ' ' . number_format($this->paid_amount, in_array($this->paid_currency, ['NGN', 'GHS']) ? 0 : 2);
    }
}