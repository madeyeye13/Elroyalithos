@extends('layouts.dashhead')

@section('title', 'El Royalithos | E-Learning Viewer')

@section('content')

<body class="bg-gray-50 font-inter">

    <style>
        .collapsed {
            display: none;
        }
        
        .expanded {
            display: block;
        }

        .video-container {
            position: relative;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            background: #000;
            border-radius: 8px;
            overflow: hidden;
            /* Prevent video from scrolling with page */
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .video-player {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #000;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Custom Skip Controls - Hidden by default, shown on hover */
        .custom-skip-controls {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 40px;
            pointer-events: none; /* Always none for the container */
            z-index: 1000;
            opacity: 0; /* Hidden by default */
            transition: opacity 0.3s ease;
        }

        /* Show skip controls on video container hover */
        .video-container:hover .custom-skip-controls {
            opacity: 1;
            /* Keep pointer-events: none for container, buttons handle their own events */
        }

        .skip-btn {
            background: rgba(0, 0, 0, 0.7);
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
            pointer-events: auto; /* Individual buttons can receive events */
            backdrop-filter: blur(8px);
            position: relative;
            outline: none;
            z-index: 1001; /* Ensure buttons are above overlay */
        }

        /* Only show skip button pointer events on hover */
        .video-container:not(:hover) .skip-btn {
            pointer-events: none;
        }

        .video-container:hover .skip-btn {
            pointer-events: auto;
        }

        .skip-btn:hover {
            background: rgba(162, 42, 114, 0.9);
            border-color: rgba(255, 255, 255, 0.6);
            transform: scale(1.1);
        }

        .skip-btn:active {
            transform: scale(0.95);
        }

        .skip-icon-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .skip-text {
            position: absolute;
            bottom: -2px;
            right: -2px;
            font-size: 10px;
            font-weight: bold;
            color: white;
            background: rgba(162, 42, 114, 0.9);
            border-radius: 50%;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .skip-btn svg {
            width: 32px;
            height: 32px;
        }

        /* Skip feedback animation */
        .skip-feedback {
            position: absolute;
            top: -40px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
            animation: skipFeedback 1s ease-out;
        }

        @keyframes skipFeedback {
            0% {
                opacity: 0;
                transform: translateX(-50%) translateY(10px);
            }
            50% {
                opacity: 1;
                transform: translateX(-50%) translateY(0);
            }
            100% {
                opacity: 0;
                transform: translateX(-50%) translateY(-10px);
            }
        }

        /* Video.js specific styles */
        .video-js {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .video-js .vjs-big-play-button {
            background-color: rgba(162, 42, 114, 0.8);
            border-color: #a22a72;
        }

        .video-js .vjs-control-bar {
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1002; /* Higher than skip controls to ensure play button works */
        }

        .video-js .custom-skip-controls {
            z-index: 1000 !important; /* Lower than control bar */
        }

        .video-js .vjs-progress-control .vjs-progress-holder .vjs-play-progress {
            background-color: #a22a72;
        }

        .video-controls {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0,0,0,0.7));
            padding: 20px;
            border-radius: 0 0 8px 8px;
        }

        .progress-bar {
            width: 100%;
            height: 4px;
            background: rgba(255,255,255,0.3);
            border-radius: 2px;
            margin-bottom: 15px;
            cursor: pointer;
        }

        .progress-fill {
            height: 100%;
            background: #a22a72;
            border-radius: 2px;
            width: 35%;
            transition: width 0.1s;
        }

        .fullscreen-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 9999;
            background: #000;
        }

        .fullscreen-video .video-container {
            padding-bottom: 0;
            height: 100vh;
            position: static;
        }

        /* Fix for control button positioning */
        .control-group {
            position: relative;
        }

        .control-tooltip {
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0,0,0,0.8);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            opacity: 0;
            transition: opacity 0.2s;
            pointer-events: none;
            margin-bottom: 5px;
        }

        /* Add this to your CSS to ensure icons are visible */
        .video-controls svg {
            display: inline-block !important;
            visibility: visible !important;
        }

        .control-group:hover .control-tooltip {
            opacity: 1;
        }

        /* Mobile adjustments - show controls on touch/tap */
        @media (max-width: 768px) {
            .custom-skip-controls {
                padding: 0 20px;
                opacity: 0; /* Still hidden by default on mobile */
            }
            
            /* Show on hover/touch for mobile - but keep buttons disabled when not hovering */
            .video-container:hover .custom-skip-controls,
            .video-container:active .custom-skip-controls {
                opacity: 1;
            }

            .video-container:not(:hover) .skip-btn {
                pointer-events: none;
            }

            .video-container:hover .skip-btn,
            .video-container:active .skip-btn {
                pointer-events: auto;
            }
            
            .skip-btn {
                width: 50px;
                height: 50px;
            }
            
            .skip-btn svg {
                width: 20px;
                height: 20px;
            }
        }

        @media (min-width: 728px) {
            .md-custom\:grid-cols-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (min-width: 1024px) {
            .lg-custom\:grid-cols-4 {
                grid-template-columns: 2fr 1fr;
            }
        }

        /* Loading spinner */
        .loading-spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #a22a72;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 15;
        }

        @keyframes spin {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Ensure video container doesn't interfere with page scroll */
        .video-section {
            position: relative;
            isolation: isolate;
        }

        /* Alternative approach for preventing video scroll - use this if sticky doesn't work well */
        .video-container.fixed-video {
            position: fixed;
            top: 20px;
            left: 20px;
            right: 20px;
            max-width: 800px;
            margin: 0 auto;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        @media (min-width: 1024px) {
            .video-container.fixed-video {
                left: 2rem;
                right: auto;
                width: calc(66.666667% - 2rem);
            }
        }
</style>


    <div class="min-h-screen" style="margin-top:50px">
        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg-custom:grid-cols-4 gap-0 lg:gap-6 lg:p-6">
            <!-- Left Side - Video Section -->
            <div class="lg:col-span-1">
                <!-- Video Player -->
                <div id="videoSection" class="bg-white rounded-none lg:rounded-lg shadow-sm overflow-hidden">
                    <div class="video-container">
                        <div class="video-player" id="videoPlayerContainer">
                            @if(isset($currentVideo))
                                {!! $currentVideo->getVideoPlayerHtml() !!}
                            @else
                                <!-- Placeholder Video -->
                                <div class="text-center text-white">
                                    <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.5 5.5v9l7-4.5-7-4.5z" />
                                    </svg>
                                    <h3 class="text-lg font-semibold mb-2">
                                        {{ $course->modules->first()->videos->first()->title ?? 'Select a video to start' }}
                                    </h3>
                                    <p class="text-sm opacity-75">{{ $course->title }}</p>
                                </div>
                            @endif
                            
                            <!-- Loading indicator -->
                            <div id="videoLoading" class="loading-spinner" style="display: none;"></div>
                            
                            <!-- Only show controls when no video is loaded (placeholder state) -->
                            @if(!isset($currentVideo))
                                <div class="video-controls">
                                    <div class="progress-bar">
                                        <div class="progress-fill" style="width: 0%"></div>
                                    </div>
                                    
                                    <div class="flex items-center justify-between text-white">
                                        <div class="flex items-center space-x-4">
                                            <div class="control-group">
                                                <button class="hover:text-brand-purple transition-colors opacity-50 cursor-not-allowed" title="Select a video to play">
                                                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M6.5 5.5v9l7-4.5-7-4.5z" />
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            <span class="text-sm opacity-50">00:00 / 00:00</span>
                                        </div>
                                        
                                        <div class="flex items-center space-x-4">
                                            <div class="control-group">
                                                <button class="hover:text-brand-purple transition-colors opacity-50 cursor-not-allowed" title="Select a video to play">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M11 5L6 9H2v6h4l5 4V5z"/>
                                                    </svg>
                                                </button>
                                            </div>
                                            
                                            <div class="control-group">
                                                <button class="hover:text-brand-purple transition-colors opacity-50 cursor-not-allowed" title="Select a video to play">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V6a2 2 0 012-2h2M4 16v2a2 2 0 002 2h2m8-16h2a2 2 0 012 2v2m-4 12h2a2 2 0 002-2v-2"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Course Info (Sticky Header) -->
                    <div class="sticky-header p-4 md:p-6">
                        <h1 class="text-lg md:text-xl font-bold text-gray-900 mb-2 font-poppins">
                            {{ strtoupper($course->title) }}
                        </h1>
                        <div class="flex items-center text-sm text-gray-600">
                            @if($course->instructor_avatar)
                                <img src="{{ asset('storage/' . $course->instructor_avatar) }}" alt="{{ $course->instructor_name }}" class="w-6 h-6 rounded-full mr-2">
                            @else
                                <div class="w-6 h-6 bg-gray-300 rounded-full mr-2"></div>
                            @endif
                            <span>{{ $course->instructor_name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Course Content -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-none lg:rounded-lg shadow-sm">
                    <div class="sticky-header p-4 md:p-6">
                        <h2 class="text-lg md:text-xl font-bold text-gray-900">Course Content</h2>
                    </div>
                    
                    <div class="max-h-screen overflow-y-auto pb-4">
                        <div class="space-y-1">
                            @foreach($course->modules as $moduleIndex => $module)
                                <!-- Module {{ $moduleIndex + 1 }} -->
                                <div class="border-b border-gray-100">
                                    <div class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-50" onclick="toggleModule('module-{{ $module->id }}')">
                                        <div class="flex items-center flex-1">
                                            <span class="text-sm font-semibold text-gray-800 mr-3">{{ str_pad($moduleIndex + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                            <div class="flex-1">
                                                <h3 class="font-medium text-gray-800 text-sm">{{ strtoupper($module->title) }}</h3>
                                                <p class="text-xs text-gray-500">
                                                    {{ $module->videos->count() }} lessons • 
                                                    {{ $module->videos->sum('duration') ? gmdate('H:i:s', $module->videos->sum('duration')) : '0:00' }}
                                                </p>
                                            </div>
                                        </div>
                                        <svg id="arrow-{{ $module->id }}" class="w-4 h-4 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                    
                                    <div id="module-{{ $module->id }}" class="{{ $moduleIndex === 0 ? 'expanded' : 'collapsed' }} bg-gray-50">
                                        <div class="space-y-0">
                                            @foreach($module->videos as $video)
                                                @php
                                                    $isCurrentVideo = isset($currentVideo) && $currentVideo->id === $video->id;
                                                    $videoProgress = null;
                                                    if (auth()->check()) {
                                                        $videoProgress = $video->getWatchProgressForUser(auth()->id());
                                                    }
                                                @endphp
                                                <div class="flex items-center py-3 px-4 hover:bg-gray-100 cursor-pointer {{ $isCurrentVideo ? 'border-l-4 border-purple-600 bg-purple-50' : '' }}" 
                                                     onclick="playVideo('{{ $video->id }}', '{{ $video->title }}', '{{ $video->duration_formatted }}')">
                                                    <svg class="w-4 h-4 {{ $isCurrentVideo ? 'text-purple-600' : 'text-gray-400' }} mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                        <path d="M6.5 5.5v9l7-4.5-7-4.5z" />
                                                    </svg>
                                                    <div class="flex-1">
                                                        <span class="text-sm text-gray-700">{{ strtoupper($video->title) }}</span>
                                                        <div class="flex items-center mt-1">
                                                            <span class="text-xs text-gray-500">{{ $video->duration_formatted }}</span>
                                                            @if($videoProgress && $videoProgress->is_completed)
                                                                <div class="w-2 h-2 bg-purple-600 rounded-full ml-2"></div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Video.js JavaScript -->
    <script src="https://vjs.zencdn.net/8.10.0/video.min.js"></script>
    <!-- YouTube plugin for Video.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/videojs-youtube/3.0.1/Youtube.min.js"></script>
    <!-- Vimeo plugin for Video.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/videojs-vimeo/3.0.1/videojs-vimeo.min.js"></script>


    <script>
       // Global variables
let currentPlayer = null;
let currentVideoId = null;
let currentVideoData = null;
let autoPlayNext = true;
let progressUpdateInterval = null;

// Course videos data (you'll need to pass this from your Laravel controller)
const courseVideos = @json($course->modules->flatMap->videos->values());

// Initialize the application
document.addEventListener('DOMContentLoaded', function() {
    initializeVideoPlayer();
    initializeModuleToggles();
    
    // Check for previously watched video in sessionStorage
    const savedVideoId = sessionStorage.getItem('currentVideoId');
    const savedVideoTitle = sessionStorage.getItem('currentVideoTitle');
    
    if (savedVideoId && !@json(isset($currentVideo))) {
        // Find the saved video in courseVideos
        const savedVideo = courseVideos.find(video => video.id == savedVideoId);
        if (savedVideo) {
            console.log('Restoring previously watched video:', savedVideo.title);
            playVideo(savedVideo.id, savedVideo.title, savedVideo.duration_formatted);
        } else {
            // Fallback to first video if saved video not found
            loadFirstVideo();
        }
    } else if (!@json(isset($currentVideo)) && courseVideos.length > 0) {
        // Auto-load first video if no current video is set and no saved video
        loadFirstVideo();
    }
});

// Load first video
function loadFirstVideo() {
    if (courseVideos.length > 0) {
        const firstVideo = courseVideos[0];
        playVideo(firstVideo.id, firstVideo.title, firstVideo.duration_formatted);
    }
}

// Initialize video player functionality
function initializeVideoPlayer() {
    // If there's a current video, initialize it
    @if(isset($currentVideo))
        // Add a small delay to ensure DOM is ready
        setTimeout(() => {
            playVideo('{{ $currentVideo->id }}', '{{ $currentVideo->title }}', '{{ $currentVideo->duration_formatted }}');
        }, 100);
    @endif
}

// Initialize module dropdown toggles
function initializeModuleToggles() {
    // Set initial arrow directions
    document.querySelectorAll('[id^="arrow-"]').forEach(arrow => {
        const moduleId = arrow.id.replace('arrow-', '');
        const moduleContent = document.getElementById(`module-${moduleId}`);
        if (moduleContent) {
            if (moduleContent.classList.contains('expanded')) {
                arrow.style.transform = 'rotate(180deg)';
            }
        }
    });
}

// Toggle module dropdown
function toggleModule(moduleId) {
    const moduleContent = document.getElementById(moduleId);
    const moduleArrow = document.getElementById(`arrow-${moduleId.replace('module-', '')}`);
    
    if (moduleContent && moduleArrow) {
        if (moduleContent.classList.contains('collapsed')) {
            // Expand
            moduleContent.classList.remove('collapsed');
            moduleContent.classList.add('expanded');
            moduleArrow.style.transform = 'rotate(180deg)';
        } else {
            // Collapse
            moduleContent.classList.remove('expanded');
            moduleContent.classList.add('collapsed');
            moduleArrow.style.transform = 'rotate(0deg)';
        }
    }
}

// Play video function
function playVideo(videoId, title, duration) {
    if (currentVideoId === videoId) {
        return; // Already playing this video
    }

    console.log('Attempting to play video:', videoId);
    
    // Show loading indicator
    showLoading();

    // Store current video info in sessionStorage
    sessionStorage.setItem('currentVideoId', videoId);
    sessionStorage.setItem('currentVideoTitle', title);

    // Dispose of current player if exists
    if (currentPlayer) {
        try {
            currentPlayer.dispose();
        } catch (e) {
            console.log('Error disposing player:', e);
        }
        currentPlayer = null;
    }

    // Fetch video data
    fetch(`/course/video/${videoId}`)
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Video data received:', data);
            if (data.success) {
                loadVideoPlayer(data);
                currentVideoId = videoId;
                currentVideoData = data;
                updateVideoSelection(videoId);
            } else {
                console.error('Error loading video:', data.error);
                hideLoading();
                alert('Error loading video: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error fetching video:', error);
            hideLoading();
            alert('Error loading video: ' + error.message);
        });
}

// Load video player with Video.js
function loadVideoPlayer(videoData) {
    const playerContainer = document.getElementById('videoPlayerContainer');
    
    if (!playerContainer) {
        console.error('Video player container not found');
        hideLoading();
        return;
    }
    
    console.log('Loading video player with data:', videoData);
    
    // Clear container
    playerContainer.innerHTML = videoData.videoHtml;
    
    // Find the video element
    const videoElement = playerContainer.querySelector('video');
    
    if (videoElement) {
        console.log('Video element found:', videoElement);
        
        // Check if Video.js is available
        if (typeof videojs !== 'undefined') {
            // Wait for Video.js to initialize
            setTimeout(() => {
                try {
                    const player = videojs(videoElement.id, {
                        controls: true,
                        preload: 'metadata',
                        fluid: true,
                        responsive: true,
                        playbackRates: [0.5, 1, 1.25, 1.5, 2],
                        plugins: {}
                    });
                    
                    if (player) {
                        currentPlayer = player;
                        
                        player.ready(() => {
                            console.log('Video.js player is ready');
                            
                            // Resume from last position if available
                            if (videoData.lastWatchTime > 0) {
                                player.currentTime(videoData.lastWatchTime);
                            }
                            
                            // Initialize tracking
                            initializeVideoTracking(player, videoData.videoId);
                            
                            // Setup skip controls AFTER player is ready
                            setTimeout(() => {
                                setupSkipControls(player, videoData.videoId);
                            }, 500);
                            
                            hideLoading();
                        });
                        
                        // Handle player errors
                        player.on('error', function() {
                            console.error('Video.js player error:', player.error());
                            hideLoading();
                            alert('Error playing video: ' + (player.error()?.message || 'Unknown error'));
                        });
                        
                    } else {
                        console.error('Failed to initialize Video.js player');
                        hideLoading();
                    }
                } catch (e) {
                    console.error('Error initializing Video.js:', e);
                    hideLoading();
                }
            }, 500);
        } else {
            console.error('Video.js is not available');
            hideLoading();
        }
    } else {
        console.log('No video element found, checking for iframe or other embedded content');
        
        // Check for iframe (YouTube, Vimeo, etc.)
        const iframe = playerContainer.querySelector('iframe');
        if (iframe) {
            console.log('Iframe found:', iframe.src);
            hideLoading();
            return;
        }
        
        // Check for direct video HTML
        const directVideo = playerContainer.querySelector('video');
        if (directVideo) {
            console.log('Direct video element found');
            if (!directVideo.hasAttribute('controls')) {
                directVideo.setAttribute('controls', 'true');
            }
            hideLoading();
            return;
        }
        
        console.error('No playable video content found');
        hideLoading();
        alert('No playable video content found');
    }
}

// Setup skip controls for the player
function setupSkipControls(player, videoId) {
    console.log('Setting up skip controls for video:', videoId);
    
    const skipBackBtn = document.getElementById(`skip-back-video-${videoId}`);
    const skipForwardBtn = document.getElementById(`skip-forward-video-${videoId}`);
    
    console.log('Skip back button:', skipBackBtn);
    console.log('Skip forward button:', skipForwardBtn);
    
    if (skipBackBtn) {
        // Remove any existing event listeners
        skipBackBtn.removeEventListener('click', skipBackHandler);
        skipBackBtn.addEventListener('click', skipBackHandler);
        console.log('Skip back button event listener added');
    } else {
        console.warn('Skip back button not found with ID:', `skip-back-video-${videoId}`);
    }
    
    if (skipForwardBtn) {
        // Remove any existing event listeners
        skipForwardBtn.removeEventListener('click', skipForwardHandler);
        skipForwardBtn.addEventListener('click', skipForwardHandler);
        console.log('Skip forward button event listener added');
    } else {
        console.warn('Skip forward button not found with ID:', `skip-forward-video-${videoId}`);
    }
    
    function skipBackHandler(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Skip back clicked');
        skipBackward(player);
    }
    
    function skipForwardHandler(e) {
        e.preventDefault();
        e.stopPropagation();
        console.log('Skip forward clicked');
        skipForward(player);
    }
}

// Skip backward 15 seconds
function skipBackward(player) {
    if (!player) return;
    
    const currentTime = player.currentTime();
    const newTime = Math.max(0, currentTime - 15);
    player.currentTime(newTime);
    showSkipFeedback('backward', '⏪ -15s');
    console.log(`Skipped backward 15s: ${currentTime}s → ${newTime}s`);
}

// Skip forward 15 seconds
function skipForward(player) {
    if (!player) return;
    
    const currentTime = player.currentTime();
    const duration = player.duration();
    const newTime = Math.min(duration, currentTime + 15);
    player.currentTime(newTime);
    showSkipFeedback('forward', '⏩ +15s');
    console.log(`Skipped forward 15s: ${currentTime}s → ${newTime}s`);
}

// Show skip feedback with improved positioning
function showSkipFeedback(direction, text) {
    // Remove existing feedback
    const existingFeedback = document.querySelector('.skip-feedback-overlay');
    if (existingFeedback) {
        existingFeedback.remove();
    }
    
    // Create feedback overlay
    const playerContainer = document.getElementById('videoPlayerContainer');
    if (playerContainer) {
        const feedback = document.createElement('div');
        feedback.className = 'skip-feedback-overlay';
        feedback.style.cssText = `
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0, 0, 0, 0.9);
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            z-index: 2000;
            pointer-events: none;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            animation: skipFeedbackPulse 1.2s ease-out;
        `;
        
        feedback.innerHTML = text;
        
        // Ensure container has relative positioning
        if (getComputedStyle(playerContainer).position === 'static') {
            playerContainer.style.position = 'relative';
        }
        
        playerContainer.appendChild(feedback);
        
        // Remove after animation completes
        setTimeout(() => {
            if (feedback.parentNode) {
                feedback.parentNode.removeChild(feedback);
            }
        }, 1200);
    }
}

// Add CSS for skip feedback animation
const skipFeedbackStyle = document.createElement('style');
skipFeedbackStyle.textContent = `
    @keyframes skipFeedbackPulse {
        0% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.8);
        }
        20% {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1.1);
        }
        40% {
            transform: translate(-50%, -50%) scale(1);
        }
        80% {
            opacity: 1;
            transform: translate(-50%, -50%) scale(1);
        }
        100% {
            opacity: 0;
            transform: translate(-50%, -50%) scale(0.9);
        }
    }
`;
document.head.appendChild(skipFeedbackStyle);

// Rest of your existing functions remain the same...
// (initializeVideoTracking, updateVideoProgress, etc.)

// Initialize video tracking
function initializeVideoTracking(player, videoId) {
    let lastUpdateTime = 0;
    const updateInterval = 5; // Update every 5 seconds

    console.log('Initializing video tracking for video:', videoId);

    // Track progress
    player.on('timeupdate', function() {
        const currentTime = player.currentTime();
        const duration = player.duration();
        
        if (currentTime - lastUpdateTime >= updateInterval) {
            updateVideoProgress(videoId, currentTime, duration);
            lastUpdateTime = currentTime;
        }
    });

    // Handle video end
    player.on('ended', function() {
        console.log('Video ended');
        updateVideoProgress(videoId, player.duration(), player.duration(), true);
        
        if (autoPlayNext) {
            setTimeout(() => {
                playNextVideo();
            }, 2000);
        }
    });

    // Track when video starts playing
    player.on('play', function() {
        console.log('Video started playing');
        trackVideoView(videoId, player.currentTime());
    });

    // Handle pause
    player.on('pause', function() {
        console.log('Video paused');
        updateVideoProgress(videoId, player.currentTime(), player.duration());
    });
}

// Update video progress
function updateVideoProgress(videoId, watchTime, totalTime, isCompleted = false) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    
    if (!csrfToken) {
        console.error('CSRF token not found');
        return;
    }

    fetch('/course/video/progress', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content')
        },
        body: JSON.stringify({
            video_id: videoId,
            watch_time: watchTime,
            total_time: totalTime,
            is_completed: isCompleted
        })
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            if (data.is_completed) {
                updateVideoCompletionUI(videoId);
            }
        }
    })
    .catch(error => {
        console.error('Error updating progress:', error);
    });
}

// Track video view
function trackVideoView(videoId, watchTime) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    
    if (!csrfToken) {
        console.error('CSRF token not found');
        return;
    }

    fetch('/course/video/track', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken.getAttribute('content')
        },
        body: JSON.stringify({
            video_id: videoId,
            watch_time: watchTime
        })
    })
    .catch(error => {
        console.error('Error tracking view:', error);
    });
}

// Play next video
function playNextVideo() {
    const currentIndex = courseVideos.findIndex(video => video.id == currentVideoId);
    if (currentIndex !== -1 && currentIndex < courseVideos.length - 1) {
        const nextVideo = courseVideos[currentIndex + 1];
        console.log('Playing next video:', nextVideo.title);
        playVideo(nextVideo.id, nextVideo.title, nextVideo.duration_formatted);
    } else {
        console.log('No next video available');
    }
}

// Play previous video
function playPreviousVideo() {
    const currentIndex = courseVideos.findIndex(video => video.id == currentVideoId);
    if (currentIndex > 0) {
        const prevVideo = courseVideos[currentIndex - 1];
        console.log('Playing previous video:', prevVideo.title);
        playVideo(prevVideo.id, prevVideo.title, prevVideo.duration_formatted);
    } else {
        console.log('No previous video available');
    }
}

// Update video selection in UI
function updateVideoSelection(videoId) {
    // Remove current selection
    document.querySelectorAll('.border-l-4').forEach(el => {
        el.classList.remove('border-l-4', 'border-purple-600', 'bg-purple-50');
        const icon = el.querySelector('svg');
        if (icon) {
            icon.classList.remove('text-purple-600');
            icon.classList.add('text-gray-400');
        }
    });

    // Add selection to current video
    const videoElement = document.querySelector(`[onclick*="${videoId}"]`);
    if (videoElement) {
        videoElement.classList.add('border-l-4', 'border-purple-600', 'bg-purple-50');
        const icon = videoElement.querySelector('svg');
        if (icon) {
            icon.classList.remove('text-gray-400');
            icon.classList.add('text-purple-600');
        }
    }
}

// Update completion UI
function updateVideoCompletionUI(videoId) {
    const videoElement = document.querySelector(`[onclick*="${videoId}"]`);
    if (videoElement) {
        const existingDot = videoElement.querySelector('.bg-purple-600.rounded-full');
        if (!existingDot) {
            const duration = videoElement.querySelector('.text-xs.text-gray-500');
            if (duration) {
                const completionDot = document.createElement('div');
                completionDot.className = 'w-2 h-2 bg-purple-600 rounded-full ml-2';
                duration.appendChild(completionDot);
            }
        }
    }
}

// Show loading indicator
function showLoading() {
    const loading = document.getElementById('videoLoading');
    if (loading) {
        loading.style.display = 'block';
    }
}

// Hide loading indicator
function hideLoading() {
    const loading = document.getElementById('videoLoading');
    if (loading) {
        loading.style.display = 'none';
    }
}

// Enhanced keyboard shortcuts (same as before)
document.addEventListener('keydown', function(e) {
    if (currentPlayer && !e.target.matches('input, textarea, [contenteditable]')) {
        switch(e.key) {
            case ' ':
                e.preventDefault();
                if (currentPlayer.paused()) {
                    currentPlayer.play();
                } else {
                    currentPlayer.pause();
                }
                break;
            case 'ArrowLeft':
                e.preventDefault();
                if (e.shiftKey) {
                    skipBackward(currentPlayer);
                } else {
                    const currentTime = currentPlayer.currentTime();
                    currentPlayer.currentTime(Math.max(0, currentTime - 10));
                    showSkipFeedback('backward', '⏪ -10s');
                }
                break;
            case 'ArrowRight':
                e.preventDefault();
                if (e.shiftKey) {
                    skipForward(currentPlayer);
                } else {
                    const currentTime = currentPlayer.currentTime();
                    currentPlayer.currentTime(currentTime + 10);
                    showSkipFeedback('forward', '⏩ +10s');
                }
                break;
            case 'ArrowUp':
                e.preventDefault();
                const currentVolume = currentPlayer.volume();
                const newVolumeUp = Math.min(1, currentVolume + 0.1);
                currentPlayer.volume(newVolumeUp);
                showSkipFeedback('volume', `🔊 ${Math.round(newVolumeUp * 100)}%`);
                break;
            case 'ArrowDown':
                e.preventDefault();
                const currentVolumeDown = currentPlayer.volume();
                const newVolumeDown = Math.max(0, currentVolumeDown - 0.1);
                currentPlayer.volume(newVolumeDown);
                showSkipFeedback('volume', `🔉 ${Math.round(newVolumeDown * 100)}%`);
                break;
            case 'f':
            case 'F':
                e.preventDefault();
                if (currentPlayer.isFullscreen()) {
                    currentPlayer.exitFullscreen();
                } else {
                    currentPlayer.requestFullscreen();
                }
                break;
            case 'm':
            case 'M':
                e.preventDefault();
                if (currentPlayer.muted()) {
                    currentPlayer.muted(false);
                    showSkipFeedback('volume', '🔊 Unmuted');
                } else {
                    currentPlayer.muted(true);
                    showSkipFeedback('volume', '🔇 Muted');
                }
                break;
            case 'k':
            case 'K':
                e.preventDefault();
                if (currentPlayer.paused()) {
                    currentPlayer.play();
                } else {
                    currentPlayer.pause();
                }
                break;
            case 'j':
            case 'J':
                e.preventDefault();
                skipBackward(currentPlayer);
                break;
            case 'l':
            case 'L':
                e.preventDefault();
                skipForward(currentPlayer);
                break;
        }
    }
});

// Handle page visibility change
document.addEventListener('visibilitychange', function() {
    if (currentPlayer && document.hidden) {
        currentPlayer.pause();
    }
});
// Clean up on page unload
window.addEventListener('beforeunload', function() {
    if (currentPlayer) {
        // Save current progress before leaving
        if (currentVideoId) {
            updateVideoProgress(currentVideoId, currentPlayer.currentTime(), currentPlayer.duration());
        }
        try {
            currentPlayer.dispose();
        } catch (e) {
            console.log('Error disposing player on unload:', e);
        }
    }
});

// Double-click to toggle fullscreen
document.addEventListener('DOMContentLoaded', function() {
    document.addEventListener('dblclick', function(e) {
        if (currentPlayer && e.target.closest('#videoPlayerContainer')) {
            e.preventDefault();
            if (currentPlayer.isFullscreen()) {
                currentPlayer.exitFullscreen();
            } else {
                currentPlayer.requestFullscreen();
            }
        }
    });
});

// Add global functions for external access
window.videoPlayerAPI = {
    getCurrentPlayer: () => currentPlayer,
    getCurrentVideoId: () => currentVideoId,
    skipForward: () => currentPlayer && skipForward(currentPlayer),
    skipBackward: () => currentPlayer && skipBackward(currentPlayer),
    playVideo: playVideo,
    playNextVideo: playNextVideo,
    playPreviousVideo: playPreviousVideo,
    toggleAutoPlay: () => { autoPlayNext = !autoPlayNext; return autoPlayNext; }
};
    </script>


</body>
@endsection