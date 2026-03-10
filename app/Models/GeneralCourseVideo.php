<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GeneralCourseVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'general_course_id',
        'general_course_module_id',
        'title',
        'description',
        'video_file',
        'video_url',
        'duration',
        'order_index',
        'is_active',
    ];

    protected $casts = [
        'duration' => 'integer',
        'order_index' => 'integer',
        'is_active' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(GeneralCourse::class, 'general_course_id');
    }

    public function module(): BelongsTo
    {
        return $this->belongsTo(GeneralCourseModule::class, 'general_course_module_id');
    }

    public function watchProgress(): HasMany
    {
        return $this->hasMany(GeneralVideoWatchProgress::class, 'course_video_id');
    }

    public function getVideoSourceAttribute(): ?string
    {
        return $this->video_file ?? $this->video_url;
    }

    public function isUploadedVideo(): bool
    {
        return !empty($this->video_file);
    }

    public function isExternalVideo(): bool
    {
        return !empty($this->video_url);
    }

    /**
     * Generate HTML for video player with proper streaming support
     */
    public function getVideoPlayerHtml()
{
    if ($this->video_file) {
        // For uploaded videos
        $streamUrl = route('general-course.stream-video', [
            'course' => $this->general_course_id, 
            'video' => $this->id
        ]);
        
        return '
        <video 
            id="video-player" 
            class="video-js vjs-default-skin w-full h-full" 
            controls 
            preload="auto" 
            data-setup="{}"
        >
            <source src="' . $streamUrl . '" type="video/mp4">
            <p class="vjs-no-js">
                To view this video please enable JavaScript, and consider upgrading to a web browser that
                <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>.
            </p>
        </video>';
    } elseif ($this->video_url) {
        // For external video URLs (YouTube, Vimeo, etc.)
        if (strpos($this->video_url, 'youtube.com') !== false || strpos($this->video_url, 'youtu.be') !== false) {
            // YouTube embed
            $videoId = $this->extractYouTubeId($this->video_url);
            return '
            <iframe 
                src="https://www.youtube.com/embed/' . $videoId . '" 
                frameborder="0" 
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                allowfullscreen
                class="w-full h-full">
            </iframe>';
        } elseif (strpos($this->video_url, 'vimeo.com') !== false) {
            // Vimeo embed
            $videoId = $this->extractVimeoId($this->video_url);
            return '
            <iframe 
                src="https://player.vimeo.com/video/' . $videoId . '" 
                frameborder="0" 
                allow="autoplay; fullscreen; picture-in-picture" 
                allowfullscreen
                class="w-full h-full">
            </iframe>';
        } else {
            // Generic video URL
            return '
            <video 
                id="video-player" 
                class="video-js vjs-default-skin w-full h-full" 
                controls 
                preload="auto" 
                data-setup="{}"
            >
                <source src="' . $this->video_url . '" type="video/mp4">
                <p class="vjs-no-js">
                    To view this video please enable JavaScript, and consider upgrading to a web browser that
                    <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>.
                </p>
            </video>';
        }
    }
    
    return '
    <div class="flex items-center justify-center h-full text-center text-white bg-gray-900">
        <div>
            <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
            </svg>
            <h3 class="text-lg font-semibold mb-2">Video Not Available</h3>
            <p class="text-sm opacity-75">Please contact administrator</p>
        </div>
    </div>';
}

    /**
     * Get poster URL for video thumbnail
     */
    public function getPosterUrl(): string
    {
        // You can implement logic to generate or store video thumbnails
        // For now, return a placeholder
        return sprintf(
            'https://via.placeholder.com/1920x1080/000000/ffffff?text=%s',
            urlencode($this->title)
        );
    }

    /**
     * Check if URL is a YouTube URL
     */
    private function isYouTubeUrl(string $url): bool
    {
        return preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/', $url);
    }

    /**
     * Check if URL is a Vimeo URL
     */
    private function isVimeoUrl(string $url): bool
    {
        return preg_match('/vimeo\.com\/(\d+)/', $url);
    }

    /**
     * Get YouTube embed HTML
     */
    private function getYouTubeEmbedHtml(): string
    {
        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/', $this->video_url, $matches);
        $videoId = $matches[1] ?? '';

        if (empty($videoId)) {
            return '<div class="text-center text-white py-8"><p>Invalid YouTube URL</p></div>';
        }

        return sprintf(
            '<div class="relative w-full h-full">
                <iframe
                    class="absolute inset-0 w-full h-full"
                    src="https://www.youtube.com/embed/%s?enablejsapi=1&rel=0&modestbranding=1"
                    title="%s"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    data-video-id="%s">
                </iframe>
            </div>',
            $videoId,
            htmlspecialchars($this->title),
            $this->id
        );
    }

    /**
     * Get Vimeo embed HTML
     */
    private function getVimeoEmbedHtml(): string
    {
        preg_match('/vimeo\.com\/(\d+)/', $this->video_url, $matches);
        $videoId = $matches[1] ?? '';

        if (empty($videoId)) {
            return '<div class="text-center text-white py-8"><p>Invalid Vimeo URL</p></div>';
        }

        return sprintf(
            '<div class="relative w-full h-full">
                <iframe
                    class="absolute inset-0 w-full h-full"
                    src="https://player.vimeo.com/video/%s?title=0&byline=0&portrait=0"
                    title="%s"
                    frameborder="0"
                    allow="autoplay; fullscreen; picture-in-picture"
                    allowfullscreen
                    data-video-id="%s">
                </iframe>
            </div>',
            $videoId,
            htmlspecialchars($this->title),
            $this->id
        );
    }
}