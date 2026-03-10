<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class CourseVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_module_id',
        'title',
        'description',
        'video_url',
        'video_file',
        'video_source',
        'embedded_code',
        'video_type',
        'duration',
        'order_index',
        'thumbnail',
        'is_preview',
        'is_active',
    ];

    protected $casts = [
        'is_preview' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'duration_formatted',
        'video_display_url',
    ];

    // Relationships
    public function module()
    {
        return $this->belongsTo(CourseModule::class, 'course_module_id');
    }

    public function watchProgress(): HasMany
    {
        return $this->hasMany(VideoWatchProgress::class);
    }

    // Accessor methods
    public function getDurationFormattedAttribute(): string
    {
        $minutes = floor($this->duration / 60);
        $seconds = $this->duration % 60;
        return $minutes . ':' . str_pad($seconds, 2, '0', STR_PAD_LEFT);
    }

    public function getVideoDisplayUrlAttribute(): ?string
    {
        // Return the appropriate URL based on video source
        if ($this->video_source === 'upload' && $this->video_file) {
            // Use streaming URL for uploaded videos to support range requests
            return route('course.video.stream', $this->id);
        } elseif ($this->video_source === 'url' && $this->video_url) {
            return $this->video_url;
        } elseif ($this->video_source === 'embedded' && $this->embedded_code) {
            return null; // Embedded code doesn't have a direct URL
        }
        
        // Fallback to video_url for backward compatibility
        return $this->video_url;
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        if ($this->thumbnail) {
            return Storage::url($this->thumbnail);
        }
        
        // Auto-generate thumbnail URL for YouTube videos
        if ($this->video_type === 'youtube' && $this->video_url) {
            $videoId = $this->extractYouTubeVideoId($this->video_url);
            if ($videoId) {
                return "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg";
            }
        }
        
        return null;
    }

    // Helper methods
    public function getWatchProgressForUser($userId): ?VideoWatchProgress
    {
        $enrollment = CourseEnrollment::where('user_id', $userId)
            ->where('e_course_id', $this->module->e_course_id)
            ->first();

        if (!$enrollment) {
            return null;
        }

        return $this->watchProgress()
            ->where('course_enrollment_id', $enrollment->id)
            ->first();
    }

    // Add a method to mark video as current
    public function markAsCurrent($userId) {
        // Remove current flag from other videos
        DB::table('video_watch_progress')
            ->where('user_id', $userId)
            ->update(['is_current' => false]);
        
        // Set this video as current
        $this->watchProgress()->updateOrCreate(
            ['user_id' => $userId],
            ['is_current' => true]
        );
    }

    public function isUploadedVideo(): bool
    {
        return $this->video_source === 'upload' && !empty($this->video_file);
    }

    public function isExternalVideo(): bool
    {
        return $this->video_source === 'url' && !empty($this->video_url);
    }

    public function isEmbeddedVideo(): bool
    {
        return $this->video_source === 'embedded' && !empty($this->embedded_code);
    }

    public function getVideoPlayerHtml(): string
    {
        // For embedded videos, return the embedded code as-is
        if ($this->isEmbeddedVideo()) {
            return $this->embedded_code;
        }
        
        // For YouTube videos, use Video.js with YouTube plugin
        if ($this->isExternalVideo() && $this->video_type === 'youtube') {
            $videoId = $this->extractYouTubeVideoId($this->video_url);
            if ($videoId) {
                return $this->generateVideoJsYouTubePlayer($videoId);
            }
        }
        
        // For Vimeo videos, use Video.js with Vimeo plugin
        if ($this->isExternalVideo() && $this->video_type === 'vimeo') {
            $videoId = $this->extractVimeoVideoId($this->video_url);
            if ($videoId) {
                return $this->generateVideoJsVimeoPlayer($videoId);
            }
        }
        
        // For uploaded videos or direct URLs, use standard Video.js player
        if ($this->isUploadedVideo() || ($this->isExternalVideo() && $this->video_type === 'direct')) {
            $videoUrl = $this->video_display_url;
            return $this->generateVideoJsPlayer($videoUrl);
        }
        
        return '<p>Video not available</p>';
    }

    private function generateVideoJsPlayer(string $videoUrl): string
{
    $videoId = 'video-' . $this->id;
    $poster = $this->getThumbnailUrlAttribute() ? "poster='{$this->getThumbnailUrlAttribute()}'" : '';
    
    return "
    <div class='video-container debug-controls'> <!-- Added debug-controls class -->
        <video 
            id='{$videoId}' 
            class='video-js vjs-default-skin' 
            controls 
            preload='metadata' 
            width='100%' 
            height='400' 
            {$poster}
            data-setup='{}'>
            <source src='{$videoUrl}' type='video/mp4' />
            <p class='vjs-no-js'>
                To view this video please enable JavaScript, and consider upgrading to a 
                <a href='https://videojs.com/html5-video-support/' target='_blank'>web browser that supports HTML5 video</a>.
            </p>
        </video>
        
        <!-- Custom Skip Controls Overlay -->
        <div class='custom-skip-controls always-visible' id='skip-controls-{$videoId}'>
            <button class='skip-btn skip-backward' id='skip-back-video-{$this->id}' title='Rewind 15 seconds' type='button'>
                <div class='skip-icon-wrapper'>
                    <svg width='28' height='28' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2'>
                        <path d='M11 19l-7-7 7-7m8 14l-7-7 7-7'/>
                    </svg>
                    <span class='skip-text'>15</span>
                </div>
            </button>
            
            <button class='skip-btn skip-forward' id='skip-forward-video-{$this->id}' title='Fast forward 15 seconds' type='button'>
                <div class='skip-icon-wrapper'>
                    <svg width='28' height='28' viewBox='0 0 24 24' fill='none' stroke='white' stroke-width='2'>
                        <path d='M13 5l7 7-7 7M5 5l7 7-7 7'/>
                    </svg>
                    <span class='skip-text'>15</span>
                </div>
            </button>
        </div>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof videojs !== 'undefined') {
            const player = videojs('{$videoId}', {
                fluid: true,
                responsive: true,
                playbackRates: [0.5, 1, 1.25, 1.5, 2],
                controls: true,
                preload: 'metadata',
                techOrder: ['html5'],
                html5: {
                    vhs: {
                        overrideNative: true
                    },
                    nativeVideoTracks: false,
                    nativeAudioTracks: false,
                    nativeTextTracks: false
                }
            });
            
            // Set crossorigin attribute for CORS if needed
            player.ready(function() {
                const videoEl = player.el().querySelector('video');
                if (videoEl) {
                    videoEl.setAttribute('crossorigin', 'anonymous');
                }
                
                // Store current video ID in sessionStorage when video loads
                sessionStorage.setItem('currentVideoId', '{$this->id}');
                sessionStorage.setItem('currentVideoTitle', '{$this->title}');
                
                // Skip button functionality will be handled by the main JavaScript
                console.log('Video player ready for video ID: {$this->id}');
                console.log('Skip controls should be visible now');
                
                // Debug: Log skip control elements
                const skipBack = document.getElementById('skip-back-video-{$this->id}');
                const skipForward = document.getElementById('skip-forward-video-{$this->id}');
                console.log('Skip back element:', skipBack);
                console.log('Skip forward element:', skipForward);
            });
            
            // Initialize progress tracking
            if (typeof initializeVideoTracking === 'function') {
                initializeVideoTracking(player, {$this->id});
            }
        }
    });
    </script>";
}

    private function generateVideoJsYouTubePlayer(string $videoId): string
    {
        $playerId = 'video-' . $this->id;
        
        return "
        <div class='video-container'>
            <video 
                id='{$playerId}' 
                class='video-js vjs-default-skin' 
                controls 
                preload='none' 
                width='100%' 
                height='400'
                data-setup='{}'>
                <source src='https://www.youtube.com/watch?v={$videoId}' type='video/youtube' />
                <p class='vjs-no-js'>
                    To view this video please enable JavaScript, and consider upgrading to a 
                    <a href='https://videojs.com/html5-video-support/' target='_blank'>web browser that supports HTML5 video</a>.
                </p>
            </video>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof videojs !== 'undefined') {
                const player = videojs('{$playerId}', {
                    fluid: true,
                    responsive: true,
                    techOrder: ['youtube'],
                    sources: [{
                        type: 'video/youtube',
                        src: 'https://www.youtube.com/watch?v={$videoId}'
                    }],
                    youtube: {
                        ytControls: 0,
                        modestbranding: 1,
                        rel: 0,
                        showinfo: 0,
                        iv_load_policy: 3
                    }
                });
                
                // Initialize progress tracking
                initializeVideoTracking(player, {$this->id});
            }
        });
        </script>";
    }

    private function generateVideoJsVimeoPlayer(string $videoId): string
    {
        $playerId = 'video-' . $this->id;
        
        return "
        <div class='video-container'>
            <video 
                id='{$playerId}' 
                class='video-js vjs-default-skin' 
                controls 
                preload='none' 
                width='100%' 
                height='400'
                data-setup='{}'>
                <source src='https://vimeo.com/{$videoId}' type='video/vimeo' />
                <p class='vjs-no-js'>
                    To view this video please enable JavaScript, and consider upgrading to a 
                    <a href='https://videojs.com/html5-video-support/' target='_blank'>web browser that supports HTML5 video</a>.
                </p>
            </video>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof videojs !== 'undefined') {
                const player = videojs('{$playerId}', {
                    fluid: true,
                    responsive: true,
                    techOrder: ['vimeo'],
                    sources: [{
                        type: 'video/vimeo',
                        src: 'https://vimeo.com/{$videoId}'
                    }]
                });
                
                // Initialize progress tracking
                initializeVideoTracking(player, {$this->id});
            }
        });
        </script>";
    }

    private function extractYouTubeVideoId($url): ?string
    {
        $pattern = '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i';
        preg_match($pattern, $url, $matches);
        return $matches[1] ?? null;
    }

    private function extractVimeoVideoId($url): ?string
    {
        $pattern = '/vimeo\.com\/(?:.*\/)?(\d+)/i';
        preg_match($pattern, $url, $matches);
        return $matches[1] ?? null;
    }

    // Boot method to handle file cleanup
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($video) {
            // Clean up uploaded video file when deleting
            if ($video->video_file && Storage::exists($video->video_file)) {
                Storage::delete($video->video_file);
            }
            
            // Clean up thumbnail if it's uploaded
            if ($video->thumbnail && Storage::exists($video->thumbnail)) {
                Storage::delete($video->thumbnail);
            }
        });
    }
}