<?php

namespace App\Http\Controllers;

use App\Models\GeneralCourse;
use App\Models\GeneralCourseAccessCode;
use App\Models\GeneralCourseEnrollment;
use App\Models\GeneralCourseVideo;
use App\Models\GeneralVideoWatchProgress;
use App\Models\GeneralCourseResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class GeneralCourseController extends Controller
{
    /**
     * Display the e-learning page with available courses
     */
    public function index()
{
    // Get all active courses with their access codes
    $courses = GeneralCourse::where('is_active', true)
        ->with(['accessCodes' => function($query) {
            $query->where('is_active', true);
        }])
        ->orderBy('created_at', 'desc')
        ->get();

    $seo = [
        'title' => 'General Courses - Elroyalithos',
        'description' => 'Access a range of general culinary and hospitality courses at Elroyalithos. Enroll today to expand your skills.',
        'keywords' => ['general courses', 'culinary courses', 'hospitality', 'Elroyalithos', 'skills training'],
        'canonical_url' => url('/general-courses'),
        'og_title' => 'General Courses - Elroyalithos',
        'og_description' => 'Explore a wide range of culinary and hospitality courses to boost your career.',
        'og_image' => asset('images/general-courses-cover.jpg'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'General Courses - Elroyalithos',
        'twitter_description' => 'Expand your skills with general courses in culinary and hospitality at Elroyalithos.',
        'twitter_image' => asset('images/general-courses-cover.jpg'),
    ];

    return view('general-courses', compact('courses', 'seo'));
}


    /**
     * Handle access code verification and enrollment
     */
    public function verifyAccess(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:general_courses,id',
            'access_code' => 'required|string',
            'user_name' => 'required|string|max:255',
            'remember_code' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            // Find the course
            $course = GeneralCourse::findOrFail($request->course_id);

            // Find the access code
            $accessCode = GeneralCourseAccessCode::where('code', $request->access_code)
                ->where('general_course_id', $course->id)
                ->where('is_active', true)
                ->first();

            if (!$accessCode) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid access code for this course.'
                ], 400);
            }

            // Check if access code can be used
            if (!$accessCode->canBeUsed()) {
                if ($accessCode->current_uses >= $accessCode->max_uses) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maximum users reached, please reach out to admin for new code.',
                        'type' => 'max_users_reached'
                    ], 400);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Access code is expired or inactive.'
                ], 400);
            }

            // Store course access in session instead of database
            $sessionKey = "course_access_{$course->id}";
            session([
                $sessionKey => [
                    'course_id' => $course->id,
                    'access_code_id' => $accessCode->id,
                    'user_name' => $request->user_name,
                    'granted_at' => now(),
                    'expires_at' => $accessCode->expires_at,
                ]
            ]);

            // Increment access code usage
            $accessCode->increment('current_uses');

            // Store "remember code" preference if requested
            if ($request->remember_code) {
                session()->put("remember_code_{$course->id}", $request->access_code);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Access granted! Redirecting to course...',
                'redirect_url' => route('general-course.viewer', $course->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Course access verification failed: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'An error occurred while processing your request. Please try again.'
            ], 500);
        }
    }

    /**
     * Display the course viewer
     */
    public function viewer($courseId)
    {
        // Check if user has access to this course via session
        $sessionKey = "course_access_{$courseId}";
        $courseAccess = session($sessionKey);

        if (!$courseAccess || !$this->hasValidAccess($courseAccess)) {
            return redirect()->route('general-courses.index')
                ->with('error', 'You do not have access to this course. Please enter a valid access code.');
        }

        $course = GeneralCourse::with([
            'modules.videos',
            'modules.resources',
            'videos',
            'resources'
        ])->findOrFail($courseId);

        // Get the current video (first video of first module by default)
        $currentVideo = $course->modules->first()?->videos->first();

        // Calculate course statistics
        $stats = $this->calculateCourseStats($course, $courseAccess);

        return view('general.course-viewer', compact('course', 'courseAccess', 'currentVideo', 'stats'));
    }

    /**
     * Stream video with range request support
     */
    public function streamVideo(Request $request, $courseId, $videoId)
    {
        // Check if user has access to this course via session
        $sessionKey = "course_access_{$courseId}";
        $courseAccess = session($sessionKey);

        if (!$courseAccess || !$this->hasValidAccess($courseAccess)) {
            abort(403, 'Access denied');
        }

        // Find the video
        $video = GeneralCourseVideo::where('id', $videoId)
            ->where('general_course_id', $courseId)
            ->firstOrFail();

        // Check if it's an uploaded video file
        if (!$video->video_file) {
            abort(404, 'Video file not found');
        }

        // Get the file path - check both storage locations
        $filePath = null;
        
        // First check if it's in public/storage
        if (Storage::disk('public')->exists($video->video_file)) {
            $filePath = Storage::disk('public')->path($video->video_file);
        }
        // Then check if it's in storage/app/public
        elseif (Storage::exists($video->video_file)) {
            $filePath = Storage::path($video->video_file);
        }
        // Finally check if it's a direct public path
        elseif (file_exists(public_path('storage/' . $video->video_file))) {
            $filePath = public_path('storage/' . $video->video_file);
        }
        
        if (!$filePath || !file_exists($filePath)) {
            Log::error("Video file not found for video ID {$videoId}. Tried paths: " . json_encode([
                Storage::disk('public')->path($video->video_file),
                Storage::path($video->video_file),
                public_path('storage/' . $video->video_file)
            ]));
            abort(404, 'Video file not found on server');
        }

        // Get file info
        $fileSize = filesize($filePath);
        $mimeType = $this->getVideoMimeType($filePath);

        // Handle range requests
        $rangeHeader = $request->header('Range');
        
        if (!$rangeHeader) {
            // No range request, return full file
            return response()->file($filePath, [
                'Content-Type' => $mimeType,
                'Accept-Ranges' => 'bytes',
                'Content-Length' => $fileSize,
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }

        // Parse range header
        $ranges = $this->parseRangeHeader($rangeHeader, $fileSize);
        
        if (empty($ranges)) {
            return response('Invalid range', 416, [
                'Content-Range' => "bytes */{$fileSize}"
            ]);
        }

        // Handle single range (most common case)
        $range = $ranges[0];
        $start = $range['start'];
        $end = $range['end'];
        $length = $end - $start + 1;

        // Open file and seek to start position
        $file = fopen($filePath, 'rb');
        fseek($file, $start);

        // Create response with partial content
        $response = response()->stream(function() use ($file, $length) {
            $bufferSize = 8192; // 8KB buffer
            $remaining = $length;
            
            while ($remaining > 0 && !feof($file)) {
                $chunkSize = min($bufferSize, $remaining);
                $chunk = fread($file, $chunkSize);
                echo $chunk;
                $remaining -= strlen($chunk);
                
                // Flush output to client
                if (ob_get_level()) {
                    ob_flush();
                }
                flush();
            }
            
            fclose($file);
        }, 206, [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
            'Content-Length' => $length,
            'Content-Range' => "bytes {$start}-{$end}/{$fileSize}",
            'Cache-Control' => 'public, max-age=3600',
        ]);

        return $response;
    }

    /**
     * Update video watch progress
     */
    public function updateProgress(Request $request, $courseId, $videoId)
    {
        $request->validate([
            'progress_percentage' => 'required|numeric|min:0|max:100',
            'watch_time' => 'required|integer|min:0',
        ]);

        // Check if user has access to this course via session
        $sessionKey = "course_access_{$courseId}";
        $courseAccess = session($sessionKey);

        if (!$courseAccess || !$this->hasValidAccess($courseAccess)) {
            return response()->json(['error' => 'Access denied'], 403);
        }

        // Find or create progress record
        $progress = GeneralVideoWatchProgress::updateOrCreate([
            'user_id' => null, // Since we're using session-based access
            'course_video_id' => $videoId,
            'session_id' => session()->getId(),
        ], [
            'progress_percentage' => $request->progress_percentage,
            'watch_time' => $request->watch_time,
            'is_completed' => $request->progress_percentage >= 95.0,
            'last_watched_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'is_completed' => $progress->is_completed
        ]);
    }

    /**
     * Get video player HTML for AJAX requests
     */
    public function getVideoPlayer($courseId, $videoId)
    {
        // Check if user has access to this course via session
        $sessionKey = "course_access_{$courseId}";
        $courseAccess = session($sessionKey);

        if (!$courseAccess || !$this->hasValidAccess($courseAccess)) {
            abort(403, 'Access denied');
        }

        // Find the video
        $video = GeneralCourseVideo::where('id', $videoId)
            ->where('general_course_id', $courseId)
            ->firstOrFail();

        // Generate video player HTML
        $playerHtml = $this->generateVideoPlayerHtml($video, $courseId);

        return response($playerHtml)
            ->header('Content-Type', 'text/html');
    }

    /**
     * Generate video player HTML
     */
    private function generateVideoPlayerHtml($video, $courseId)
    {
        $streamUrl = route('general-course.stream-video', ['course' => $courseId, 'video' => $video->id]);
        
        return '
        <video 
            id="video-player" 
            class="video-js vjs-default-skin w-full h-full" 
            controls 
            preload="auto" 
            data-setup="{}"
            poster=""
        >
            <source src="' . $streamUrl . '" type="video/mp4">
            <p class="vjs-no-js">
                To view this video please enable JavaScript, and consider upgrading to a web browser that
                <a href="https://videojs.com/html5-video-support/" target="_blank">supports HTML5 video</a>.
            </p>
        </video>
        <script>
            // Initialize Video.js player
            if (typeof videojs !== "undefined") {
                const player = videojs("video-player", {
                    fluid: true,
                    responsive: true,
                    playbackRates: [0.5, 1, 1.25, 1.5, 2],
                    controls: true,
                    preload: "auto"
                });
            }
        </script>';
    }

    /**
     * Get video MIME type based on file extension
     */
    private function getVideoMimeType($filePath)
    {
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        
        $videoMimeTypes = [
            'mp4' => 'video/mp4',
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
            'wmv' => 'video/x-ms-wmv',
            'flv' => 'video/x-flv',
            'm4v' => 'video/x-m4v'
        ];

        return $videoMimeTypes[$extension] ?? 'video/mp4';
    }

    /**
     * Parse HTTP Range header
     */
    private function parseRangeHeader($rangeHeader, $fileSize)
    {
        $ranges = [];
        
        // Remove "bytes=" prefix
        $rangeHeader = str_replace('bytes=', '', $rangeHeader);
        
        // Split multiple ranges (though we'll only handle the first one)
        $rangeSpecs = explode(',', $rangeHeader);
        
        foreach ($rangeSpecs as $rangeSpec) {
            $rangeSpec = trim($rangeSpec);
            
            if (strpos($rangeSpec, '-') === false) {
                continue;
            }
            
            list($start, $end) = explode('-', $rangeSpec, 2);
            
            $start = $start === '' ? null : intval($start);
            $end = $end === '' ? null : intval($end);
            
            // Handle different range formats
            if ($start !== null && $end !== null) {
                // Range: bytes=start-end
                if ($start > $end || $start >= $fileSize) {
                    continue;
                }
                $end = min($end, $fileSize - 1);
            } elseif ($start !== null && $end === null) {
                // Range: bytes=start-
                if ($start >= $fileSize) {
                    continue;
                }
                $end = $fileSize - 1;
            } elseif ($start === null && $end !== null) {
                // Range: bytes=-end (suffix range)
                $start = max(0, $fileSize - $end);
                $end = $fileSize - 1;
            } else {
                continue;
            }
            
            $ranges[] = [
                'start' => $start,
                'end' => $end
            ];
        }
        
        return $ranges;
    }

    /**
     * Calculate course statistics
     */
    private function calculateCourseStats($course, $courseAccess)
    {
        // This is a simplified version - you might want to implement more sophisticated tracking
        $totalVideos = $course->videos->count();
        $totalCourseTime = $course->videos->sum('duration');
        
        return [
            'total_videos' => $totalVideos,
            'total_course_time' => $totalCourseTime,
            'completed_videos' => 0, // Implement based on your progress tracking
            'overall_progress' => 0, // Implement based on your progress tracking
            'total_watch_time' => 0, // Implement based on your progress tracking
            'remaining_time' => $totalCourseTime, // Implement based on your progress tracking
        ];
    }

    /**
     * Check if the session-based access is still valid
     */
    private function hasValidAccess($courseAccess)
    {
        if (!$courseAccess) {
            return false;
        }

        // Check if access has expired
        if (isset($courseAccess['expires_at']) && $courseAccess['expires_at']) {
            $expiresAt = \Carbon\Carbon::parse($courseAccess['expires_at']);
            if ($expiresAt->isPast()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get saved access code for a course (for "don't ask next time" feature)
     */
    public function getSavedCode(Request $request)
    {
        $courseId = $request->course_id;
        $savedCode = session("remember_code_{$courseId}");

        if ($savedCode) {
            return response()->json([
                'has_saved_code' => true,
                'code' => $savedCode
            ]);
        }

        return response()->json([
            'has_saved_code' => false
        ]);
    }

    /**
     * Clear saved access code
     */
    public function clearSavedCode(Request $request)
    {
        $courseId = $request->course_id;
        session()->forget("remember_code_{$courseId}");

        return response()->json(['success' => true]);
    }

    /**
     * Download course resource
     */
    public function downloadResource($courseId, $resourceId)
    {
        // Check if user has access to this course via session
        $sessionKey = "course_access_{$courseId}";
        $courseAccess = session($sessionKey);

        if (!$courseAccess || !$this->hasValidAccess($courseAccess)) {
            abort(403, 'Access denied');
        }

        // Find the resource
        $resource = GeneralCourseResource::where('id', $resourceId)
            ->where('general_course_id', $courseId)
            ->firstOrFail();

        // Check if file exists
        $filePath = Storage::path($resource->file_path);
        
        if (!file_exists($filePath)) {
            abort(404, 'Resource file not found');
        }

        // Return file download response
        return response()->download($filePath, $resource->file_name, [
            'Content-Type' => $this->getMimeType($resource->file_name),
            'Content-Disposition' => 'attachment; filename="' . $resource->file_name . '"'
        ]);
    }

    /**
     * Get MIME type for file
     */
    private function getMimeType($filename)
    {
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        $mimeTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'txt' => 'text/plain',
            'zip' => 'application/zip',
            'rar' => 'application/x-rar-compressed',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'mp4' => 'video/mp4',
            'avi' => 'video/x-msvideo',
            'mov' => 'video/quicktime',
        ];

        return $mimeTypes[$extension] ?? 'application/octet-stream';
    }
}