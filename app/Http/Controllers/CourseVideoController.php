<?php

namespace App\Http\Controllers;

use App\Models\CourseVideo;
use App\Models\VideoWatchProgress;
use App\Models\CourseEnrollment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Log;

class CourseVideoController extends Controller
{
    /**
     * Get video data for AJAX requests
     */
    public function getVideo($videoId): JsonResponse
    {
        try {
            $video = CourseVideo::with('module.course')->findOrFail($videoId);
            
            // Check if user is enrolled (if authentication is required)
            if (Auth::check()) {
                $enrollment = CourseEnrollment::where('user_id', Auth::id())
                    ->where('e_course_id', $video->module->e_course_id)
                    ->first();
                    
                // Comment out enrollment check for testing - uncomment later if needed
                // if (!$enrollment) {
                //     return response()->json(['error' => 'Not enrolled in this course'], 403);
                // }
                
                // Get watch progress
                $watchProgress = $enrollment ? $video->getWatchProgressForUser(Auth::id()) : null;
                $progressPercentage = $watchProgress ? $watchProgress->progress_percentage : 0;
                $lastWatchTime = $watchProgress ? $watchProgress->watch_time : 0;
            } else {
                $progressPercentage = 0;
                $lastWatchTime = 0;
            }
            
            // Enhanced debug information
            Log::info('Loading video:', [
                'video_id' => $video->id,
                'video_source' => $video->video_source,
                'video_file' => $video->video_file,
                'video_url' => $video->video_url,
                'video_type' => $video->video_type,
                'file_exists' => $video->video_file ? Storage::exists($video->video_file) : false,
                'full_file_path' => $video->video_file ? Storage::path($video->video_file) : null,
                'storage_disk' => config('filesystems.default'),
                'storage_path' => storage_path('app'),
            ]);
            
            $videoHtml = $video->getVideoPlayerHtml();
            
            return response()->json([
                'success' => true,
                'videoHtml' => $videoHtml,
                'title' => $video->title,
                'duration' => $video->duration_formatted,
                'durationSeconds' => $video->duration,
                'watchProgress' => $progressPercentage,
                'lastWatchTime' => $lastWatchTime,
                'description' => $video->description,
                'videoId' => $video->id,
                'videoSource' => $video->video_source,
                'videoType' => $video->video_type,
                'thumbnailUrl' => $video->getThumbnailUrlAttribute(),
                'debug' => [
                    'video_source' => $video->video_source,
                    'has_file' => !empty($video->video_file),
                    'has_url' => !empty($video->video_url),
                    'file_path' => $video->video_file,
                    'file_exists' => $video->video_file ? Storage::exists($video->video_file) : false,
                    'stream_url' => $video->video_source === 'upload' ? route('course.video.stream', $video->id) : null,
                    'storage_disk' => config('filesystems.default'),
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Video loading error:', [
                'video_id' => $videoId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'error' => 'Video not found or error loading video: ' . $e->getMessage()
            ], 404);
        }
    }
    
    /**
     * Stream video file with range request support
     */
    public function streamVideo($videoId, Request $request)
    {
        try {
            Log::info('Stream video request:', [
                'video_id' => $videoId,
                'user_agent' => $request->header('User-Agent'),
                'range_header' => $request->header('Range'),
                'method' => $request->method()
            ]);

            $video = CourseVideo::findOrFail($videoId);
            
            // Check if user is enrolled
            if (Auth::check()) {
                $enrollment = CourseEnrollment::where('user_id', Auth::id())
                    ->where('e_course_id', $video->module->e_course_id)
                    ->first();
                    
                // Uncomment this check if needed
                // if (!$enrollment) {
                //     abort(403, 'Not enrolled in this course');
                // }
            }
            
            Log::info('Video found:', [
                'video_id' => $videoId,
                'video_source' => $video->video_source,
                'video_file' => $video->video_file,
                'is_uploaded_video' => $video->isUploadedVideo()
            ]);
            
            if (!$video->isUploadedVideo() || !$video->video_file) {
                Log::error('Video streaming failed - no file:', [
                    'video_id' => $videoId,
                    'video_source' => $video->video_source,
                    'has_file' => !empty($video->video_file),
                    'is_uploaded' => $video->isUploadedVideo()
                ]);
                abort(404, 'Video file not found - not an uploaded video or no file path');
            }
            
            $filePath = $video->video_file;
            
            // Check if file exists
            if (!Storage::exists($filePath)) {
                Log::error('Video file does not exist in storage:', [
                    'video_id' => $videoId,
                    'file_path' => $filePath,
                    'storage_disk' => config('filesystems.default'),
                    'full_path_attempt' => Storage::path($filePath),
                    'storage_root' => storage_path('app'),
                    'files_in_videos_dir' => Storage::files('videos') // List files in videos directory
                ]);
                
                // Try different path variations
                $alternativePaths = [
                    'videos/uploads/' . basename($filePath),
                    'uploads/' . basename($filePath),
                    basename($filePath),
                    'public/' . $filePath,
                ];
                
                foreach ($alternativePaths as $altPath) {
                    if (Storage::exists($altPath)) {
                        Log::info('Found video at alternative path:', ['path' => $altPath]);
                        $filePath = $altPath;
                        break;
                    }
                }
                
                if (!Storage::exists($filePath)) {
                    abort(404, 'Video file not found at any expected location');
                }
            }
            
            $fullPath = Storage::path($filePath);
            $fileSize = Storage::size($filePath);
            $mimeType = Storage::mimeType($filePath) ?: 'video/mp4';
            
            Log::info('Streaming video:', [
                'video_id' => $videoId,
                'file_path' => $filePath,
                'full_path' => $fullPath,
                'file_size' => $fileSize,
                'mime_type' => $mimeType,
                'file_exists_on_disk' => file_exists($fullPath)
            ]);
            
            // Additional check for file existence on disk
            if (!file_exists($fullPath)) {
                Log::error('File does not exist on disk:', [
                    'full_path' => $fullPath,
                    'storage_path' => storage_path('app'),
                    'relative_path' => $filePath
                ]);
                abort(404, 'Video file not accessible on disk');
            }
            
            return $this->createRangeResponse($request, $fullPath, $fileSize, $mimeType);
            
        } catch (\Exception $e) {
            Log::error('Video streaming error:', [
                'video_id' => $videoId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            abort(404, 'Video streaming failed: ' . $e->getMessage());
        }
    }
    
    /**
     * Create a range-aware response for video streaming
     */
    private function createRangeResponse(Request $request, string $filePath, int $fileSize, string $mimeType)
    {
        $rangeHeader = $request->header('Range');
        
        Log::info('Creating range response:', [
            'file_path' => $filePath,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'range_header' => $rangeHeader
        ]);
        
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
        if (!preg_match('/bytes=(\d+)-(\d*)/', $rangeHeader, $matches)) {
            return response()->file($filePath, [
                'Content-Type' => $mimeType,
                'Accept-Ranges' => 'bytes',
                'Content-Length' => $fileSize,
                'Cache-Control' => 'public, max-age=3600',
            ]);
        }
        
        $start = intval($matches[1]);
        $end = !empty($matches[2]) ? intval($matches[2]) : $fileSize - 1;
        
        // Validate range
        if ($start > $end || $start >= $fileSize || $end >= $fileSize) {
            return response('Range Not Satisfiable', 416, [
                'Content-Range' => "bytes */{$fileSize}",
            ]);
        }
        
        $length = $end - $start + 1;
        
        Log::info('Serving range request:', [
            'start' => $start,
            'end' => $end,
            'length' => $length,
            'total_size' => $fileSize
        ]);
        
        return new StreamedResponse(function () use ($filePath, $start, $length) {
            $handle = fopen($filePath, 'rb');
            if ($handle === false) {
                Log::error('Failed to open file for streaming:', ['file' => $filePath]);
                return;
            }
            
            fseek($handle, $start);
            
            $chunkSize = 8192; // 8KB chunks
            $remaining = $length;
            
            while ($remaining > 0 && !feof($handle)) {
                $readSize = min($chunkSize, $remaining);
                $chunk = fread($handle, $readSize);
                
                if ($chunk === false) {
                    break;
                }
                
                echo $chunk;
                $remaining -= strlen($chunk);
                
                if (ob_get_level()) {
                    ob_flush();
                }
                flush();
            }
            
            fclose($handle);
        }, 206, [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
            'Content-Length' => $length,
            'Content-Range' => "bytes {$start}-{$end}/{$fileSize}",
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
    
    
    /**
     * Track video view
     */
    public function trackView(Request $request): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Authentication required']);
        }
        
        $request->validate([
            'video_id' => 'required|exists:course_videos,id',
            'watch_time' => 'required|numeric|min:0'
        ]);
        
        try {
            $video = CourseVideo::findOrFail($request->video_id);
            
            // Get enrollment
            $enrollment = CourseEnrollment::where('user_id', Auth::id())
                ->where('e_course_id', $video->module->e_course_id)
                ->first();
                
            if (!$enrollment) {
                return response()->json(['success' => false, 'message' => 'Not enrolled'], 403);
            }
            
            // Track the view - you can implement additional view tracking logic here
            // For example, track unique views, total views, etc.
            
            Log::info('Video view tracked:', [
                'video_id' => $request->video_id,
                'user_id' => Auth::id(),
                'watch_time' => $request->watch_time
            ]);
            
            return response()->json(['success' => true]);
            
        } catch (\Exception $e) {
            Log::error('Video view tracking error:', [
                'video_id' => $request->video_id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
    
    /**
     * Update watch progress
     */
    public function updateProgress(Request $request): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Authentication required']);
        }
        
        $request->validate([
            'video_id' => 'required|exists:course_videos,id',
            'watch_time' => 'required|numeric|min:0',
            'total_time' => 'numeric|min:0',
            'is_completed' => 'boolean'
        ]);
        
        try {
            $video = CourseVideo::findOrFail($request->video_id);
            
            // Get enrollment
            $enrollment = CourseEnrollment::where('user_id', Auth::id())
                ->where('e_course_id', $video->module->e_course_id)
                ->first();
                
            if (!$enrollment) {
                return response()->json(['success' => false, 'message' => 'Not enrolled'], 403);
            }
            
            // Use total_time from request if provided, otherwise use video duration
            $totalTime = $request->total_time ?? $video->duration;
            
            // Calculate progress percentage
            $progressPercentage = $totalTime > 0 ? ($request->watch_time / $totalTime) * 100 : 0;
            $progressPercentage = min(100, max(0, $progressPercentage)); // Cap between 0 and 100%
            
            // Determine if completed (80% threshold or explicitly marked)
            $isCompleted = $request->is_completed ?? ($progressPercentage >= 80);
            
            // Update or create watch progress
            $watchProgress = VideoWatchProgress::updateOrCreate(
                [
                    'course_enrollment_id' => $enrollment->id,
                    'course_video_id' => $video->id
                ],
                [
                    'watch_time' => $request->watch_time,
                    'progress_percentage' => $progressPercentage,
                    'is_completed' => $isCompleted,
                    'last_watched_at' => now()
                ]
            );
            
            Log::info('Video progress updated:', [
                'video_id' => $request->video_id,
                'user_id' => Auth::id(),
                'watch_time' => $request->watch_time,
                'progress_percentage' => $progressPercentage,
                'is_completed' => $isCompleted
            ]);
            
            return response()->json([
                'success' => true,
                'progress_percentage' => $progressPercentage,
                'is_completed' => $isCompleted,
                'watch_time' => $request->watch_time
            ]);
            
        } catch (\Exception $e) {
            Log::error('Video progress update error:', [
                'video_id' => $request->video_id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }
    
    /**
     * Get video progress for resuming playback
     */
    public function getProgress($videoId): JsonResponse
    {
        if (!Auth::check()) {
            return response()->json(['success' => false, 'message' => 'Authentication required']);
        }
        
        try {
            $video = CourseVideo::findOrFail($videoId);
            
            // Get enrollment
            $enrollment = CourseEnrollment::where('user_id', Auth::id())
                ->where('e_course_id', $video->module->e_course_id)
                ->first();
                
            if (!$enrollment) {
                return response()->json(['success' => false, 'message' => 'Not enrolled'], 403);
            }
            
            // Get watch progress
            $watchProgress = VideoWatchProgress::where('course_enrollment_id', $enrollment->id)
                ->where('course_video_id', $video->id)
                ->first();
            
            if ($watchProgress) {
                return response()->json([
                    'success' => true,
                    'watch_time' => $watchProgress->watch_time,
                    'progress_percentage' => $watchProgress->progress_percentage,
                    'is_completed' => $watchProgress->is_completed,
                    'last_watched_at' => $watchProgress->last_watched_at
                ]);
            }
            
            return response()->json([
                'success' => true,
                'watch_time' => 0,
                'progress_percentage' => 0,
                'is_completed' => false,
                'last_watched_at' => null
            ]);
            
        } catch (\Exception $e) {
            Log::error('Video progress retrieval error:', [
                'video_id' => $videoId,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    
    
    /**
     * Download video file
     */
    public function downloadVideo($videoId): BinaryFileResponse
    {
        try {
            $video = CourseVideo::findOrFail($videoId);
            
            // Check if user is enrolled and video is downloadable
            if (Auth::check()) {
                $enrollment = CourseEnrollment::where('user_id', Auth::id())
                    ->where('e_course_id', $video->module->e_course_id)
                    ->first();
                    
                if (!$enrollment) {
                    abort(403, 'Not enrolled in this course');
                }
            }
            
            if (!$video->isUploadedVideo() || !$video->video_file) {
                abort(404, 'Video file not found or not downloadable');
            }
            
            $filePath = $video->video_file;
            
            if (!Storage::exists($filePath)) {
                abort(404, 'Video file not found');
            }
            
            $fileName = $video->title . '.mp4';
            
            return Storage::download($filePath, $fileName);
            
        } catch (\Exception $e) {
            Log::error('Video download error:', [
                'video_id' => $videoId,
                'error' => $e->getMessage()
            ]);
            
            abort(404, 'Video not found');
        }
    }
}