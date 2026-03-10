<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>El Royalithos - Video Module Viewer</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Video.js CSS -->
    <link href="https://vjs.zencdn.net/8.5.2/video-js.css" rel="stylesheet">
    <script src="https://vjs.zencdn.net/8.5.2/video.min.js"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        .brand-purple { color: #a22a72; }
        .bg-brand-purple { background-color: #a22a72; }
        .border-brand-purple { border-color: #a22a72; }
        .brand-red { color: #e31f21; }
        .bg-brand-red { background-color: #e31f21; }
        .hover\:text-brand-purple:hover { color: #a22a72; }
        .hover\:bg-brand-purple:hover { background-color: #a22a72; }
        .bg-gradient-brand { background: linear-gradient(135deg, #a22a72 0%, #e31f21 100%); }
        .bg-gradient-brand-reverse { background: linear-gradient(135deg, #e31f21 0%, #a22a72 100%); }
        .text-gradient-brand { 
            background: linear-gradient(135deg, #a22a72, #e31f21);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }

        .progress-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            position: relative;
            background: conic-gradient(#a22a72 var(--progress, 0%), #e5e7eb var(--progress, 0%));
            flex-shrink: 0;
        }

        .progress-circle::after {
            content: '';
            position: absolute;
            inset: 6px;
            border-radius: 50%;
            background: white;
        }

        .progress-circle .progress-text {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            color: #a22a72;
            z-index: 1;
        }

        .module-dropdown {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
        }

        .module-dropdown.open {
            max-height: 2000px;
            opacity: 1;
            transition: max-height 0.6s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.3s ease;
        }

        .module-toggle {
            cursor: pointer;
            user-select: none;
            transition: all 0.3s ease;
        }

        .module-toggle:hover {
            background: linear-gradient(135deg, rgba(162, 42, 114, 0.1), rgba(227, 31, 33, 0.1));
        }

        .module-toggle i.chevron {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .module-toggle.open i.chevron {
            transform: rotate(180deg);
        }

        .current-video {
            background: linear-gradient(90deg, rgba(162, 42, 114, 0.15) 0%, rgba(227, 31, 33, 0.15) 100%);
            border-left: 4px solid #a22a72;
            transform: scale(1.02);
        }

        .video-item, .document-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
        }

        .video-item:hover, .document-item:hover {
            background: linear-gradient(90deg, rgba(162, 42, 114, 0.08) 0%, rgba(227, 31, 33, 0.08) 100%);
            transform: translateX(8px);
            border-color: rgba(162, 42, 114, 0.3);
        }

        .module-header {
            background: linear-gradient(135deg, #a22a72 0%, #e31f21 100%);
            position: relative;
            overflow: hidden;
        }

        .module-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>') repeat;
            opacity: 0.3;
        }

        /* Responsive Video Container */
        .video-wrapper {
            position: relative;
            width: 100%;
            height: 250px;
        }

        @media (min-width: 728px) {
            .video-wrapper {
                height: 400px;
            }
            
            .content-grid {
                display: grid;
                grid-template-columns: 2fr 1fr;
                gap: 2rem;
            }
        }

        @media (min-width: 1024px) {
            .video-wrapper {
                height: 500px;
            }
            
            .content-grid {
                grid-template-columns: 3fr 2fr;
                gap: 3rem;
            }
        }

        /* Video.js custom styling */
        .video-js {
            width: 100%;
            height: 100%;
        }

        .video-js .vjs-big-play-button {
            background: rgba(162, 42, 114, 0.9);
            border: none;
            border-radius: 50%;
            width: 80px;
            height: 80px;
            line-height: 80px;
            font-size: 2rem;
        }

        .video-js .vjs-control-bar {
            background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.8) 100%);
            height: 60px;
        }

        .video-js .vjs-play-progress {
            background: linear-gradient(90deg, #a22a72, #e31f21);
        }

        .video-js .vjs-volume-level {
            background: linear-gradient(90deg, #a22a72, #e31f21);
        }

        /* Custom control buttons */
        .vjs-custom-button {
            background: transparent;
            border: none;
            color: white;
            font-size: 16px;
            padding: 8px 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .vjs-custom-button:hover {
            background: rgba(162, 42, 114, 0.7);
            border-radius: 4px;
        }

        /* Enhanced animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.6s ease-out;
        }

        .video-controls-overlay {
    z-index: 10;
}

.video-controls-overlay button:hover {
    background-color: rgba(0, 0, 0, 0.8);
}

        /* Glass effect for cards */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Enhanced hover effects */
        .enhanced-hover {
            position: relative;
            overflow: hidden;
        }

        .enhanced-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(162, 42, 114, 0.1), transparent);
            transition: left 0.5s ease;
        }

        .enhanced-hover:hover::before {
            left: 100%;
        }

        /* Responsive text sizing */
        @media (max-width: 727px) {
            .responsive-text-xl { font-size: 1.125rem; }
            .responsive-text-2xl { font-size: 1.5rem; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 font-inter min-h-screen">
    <!-- Fixed Header -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm border-b border-gray-200">
        <div class="flex items-center justify-center py-4 px-6">
            <a href="/" class="text-center">
                <h1 class="text-2xl md:text-3xl font-playfair font-bold text-gradient-brand">El Royalithos</h1>
                <p class="text-xs md:text-sm text-gray-600 mt-1">Premium Learning Experience</p>
            </a>
        </div>
    </header>

    <!-- Main Content -->
<div class="pt-20 md:pt-24">
    <!-- Video Section -->
    <section class="bg-black relative">
        <div class="max-w-7xl mx-auto px-4">
            <div class="video-wrapper aspect-video relative">
                @if($course->modules->first() && $course->modules->first()->videos->first())
                    {!! $course->modules->first()->videos->first()->getVideoPlayerHtml() !!}
                @else
                    <!-- Placeholder Video -->
                    <div class="flex items-center justify-center h-full text-center text-white bg-gray-900">
                        <div>
                            <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                            </svg>
                            <h3 class="text-lg font-semibold mb-2">
                                {{ $course->modules->first()?->videos->first()?->title ?? 'Select a video to start' }}
                            </h3>
                            <p class="text-sm opacity-75">{{ $course->title }}</p>
                        </div>
                    </div>
                @endif
                
                <!-- Video Controls Overlay -->
                <div class="video-controls-overlay absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                    <div class="flex items-center space-x-8 pointer-events-auto">
                        <button id="rewind-btn" class="bg-black/50 hover:bg-black/70 text-white rounded-full p-3 transition-all duration-200 transform hover:scale-110">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M11.99 5V1l-5 5 5 5V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6h-2c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/>
                                <path d="M10.89 16h-.85v-3.26l-1.01.31v-.69l1.77-.63h.09V16zm2.15-1.58c0 .96.2 1.58.89 1.58s.89-.62.89-1.58-.2-1.58-.89-1.58-.89.62-.89 1.58zm-.19 0c0-1.39.48-2.24 1.08-2.24.6 0 1.08.85 1.08 2.24 0 1.39-.48 2.24-1.08 2.24-.6 0-1.08-.85-1.08-2.24z"/>
                            </svg>
                        </button>
                        <button id="fastforward-btn" class="bg-black/50 hover:bg-black/70 text-white rounded-full p-3 transition-all duration-200 transform hover:scale-110">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18 13c0 3.31-2.69 6-6 6s-6-2.69-6-6 2.69-6 6-6v4l5-5-5-5v4c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8h-2z"/>
                                <path d="M10.89 16h-.85v-3.26l-1.01.31v-.69l1.77-.63h.09V16zm2.15-1.58c0 .96.2 1.58.89 1.58s.89-.62.89-1.58-.2-1.58-.89-1.58-.89.62-.89 1.58zm-.19 0c0-1.39.48-2.24 1.08-2.24.6 0 1.08.85 1.08 2.24 0 1.39-.48 2.24-1.08 2.24-.6 0-1.08-.85-1.08-2.24z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Course Content -->
    <section class="max-w-7xl mx-auto px-4 py-8">
        <!-- Course Header -->
        <div class="module-header text-white p-6 md:p-8 rounded-t-2xl mb-8 relative z-10 animate-fade-in-up">
            <h2 class="responsive-text-2xl md:text-3xl font-bold">{{ $course->title }}</h2>
            <p class="text-white/90 mt-2 text-sm md:text-base">{{ $course->description }}</p>
            <div class="mt-4 flex flex-wrap gap-4 text-sm">
                <span class="bg-white/20 px-3 py-1 rounded-full">{{ $course->modules->count() }} Modules</span>
                <span class="bg-white/20 px-3 py-1 rounded-full">{{ $stats['total_course_time'] }} minutes total</span>
                <span class="bg-white/20 px-3 py-1 rounded-full">{{ $stats['total_videos'] }} Videos</span>
            </div>
        </div>

        <!-- Course Content Grid -->
        <div class="content-grid">
            <!-- Modules Column -->
            <div class="space-y-6">
                @foreach($course->modules as $moduleIndex => $module)
                <div class="glass-card rounded-2xl overflow-hidden animate-fade-in-up" style="animation-delay: {{ $moduleIndex * 0.1 }}s">
                    <div class="module-toggle flex items-center justify-between p-6 bg-gradient-to-r from-gray-50 to-white enhanced-hover cursor-pointer" 
                         data-module="module{{ $module->id }}">
                        <h3 class="responsive-text-xl md:text-xl font-semibold brand-purple flex items-center">
                            <svg class="w-6 h-6 mr-3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                @if($moduleIndex === 0)
                                    <path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM188.3 147.1c-7.6 4.2-12.3 12.3-12.3 20.9l0 176c0 8.7 4.7 16.7 12.3 20.9s16.8 4.1 24.3-.5l144-88c7.1-4.4 11.5-12.1 11.5-20.5s-4.4-16.1-11.5-20.5l-144-88c-7.4-4.5-16.7-4.7-24.3-.5z"/>
                                @else
                                    <path d="M392.8 1.2c-17-4.9-34.7 5-39.6 22l-128 448c-4.9 17 5 34.7 22 39.6s34.7-5 39.6-22l128-448c4.9-17-5-34.7-22-39.6zm80.6 120.1c-12.5 12.5-12.5 32.8 0 45.3L562.7 256l-89.4 89.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l112-112c12.5-12.5 12.5-32.8 0-45.3l-112-112c-12.5-12.5-32.8-12.5-45.3 0zm-306.7 0c-12.5-12.5-32.8-12.5-45.3 0l-112 112c-12.5 12.5-12.5 32.8 0 45.3l112 112c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256l89.4-89.4c12.5-12.5 12.5-32.8 0-45.3z"/>
                                @endif
                            </svg>
                            {{ $module->title }}
                        </h3>
                        
                        <div class="flex items-center space-x-4">
                            <span class="text-xs md:text-sm text-gray-600 bg-white px-3 py-1 rounded-full border module-duration" data-module-id="{{ $module->id }}">
                                {{ $module->videos->sum('duration') ?? 0 }} min
                            </span>
                            <svg class="w-4 h-4 text-gray-600 chevron" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                <path d="M233.4 406.6c12.5 12.5 32.8 12.5 45.3 0l192-192c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L256 338.7 86.6 169.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l192 192z"/>
                            </svg>
                        </div>
                    </div>

                    <!-- Module Content -->
                    <div class="module-dropdown {{ $moduleIndex === 0 ? 'open' : '' }}" id="module{{ $module->id }}">
                        <div class="p-6 space-y-4 bg-gradient-to-b from-white to-gray-50">
                            @foreach($module->videos as $video)
                            <div class="video-item flex items-center justify-between p-4 rounded-xl border-2 border-gray-100 cursor-pointer enhanced-hover {{ $loop->first && $moduleIndex === 0 ? 'current-video' : '' }}"
                                 data-video-id="{{ $video->id }}"
                                 data-type="video"
                                 data-title="{{ $video->title }}"
                                 data-course-id="{{ $course->id }}"
                                 data-duration="{{ $video->duration }}">
                                <div class="flex items-center flex-1">
                                    <svg class="w-6 h-6 brand-purple mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                        <path d="M0 256a256 256 0 1 1 512 0A256 256 0 1 1 0 256zM188.3 147.1c-7.6 4.2-12.3 12.3-12.3 20.9l0 176c0 8.7 4.7 16.7 12.3 20.9s16.8 4.1 24.3-.5l144-88c7.1-4.4 11.5-12.1 11.5-20.5s-4.4-16.1-11.5-20.5l-144-88c-7.4-4.5-16.7-4.7-24.3-.5z"/>
                                    </svg>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-800 mb-1">{{ $video->title }}</h4>
                                        <p class="text-sm text-gray-600">{{ $video->description }} • {{ $video->duration }} min</p>
                                    </div>
                                </div>
                                
                                <div class="ml-6">
                                    <div class="progress-circle" data-video-id="{{ $video->id }}" style="--progress: 0%">
                                        <div class="progress-text">0%</div>
                                    </div>
                                </div>
                            </div>
                            @endforeach

                            @foreach($module->resources as $resource)
                            <div class="document-item flex items-center justify-between p-4 rounded-xl border-2 border-gray-100 cursor-pointer enhanced-hover"
                                 data-type="document"
                                 data-resource-id="{{ $resource->id }}"
                                 data-title="{{ $resource->title }}">
                                <div class="flex items-center flex-1">
                                    <svg class="w-6 h-6 {{ strtolower(pathinfo($resource->file_name, PATHINFO_EXTENSION)) === 'pdf' ? 'text-red-500' : 'text-yellow-500' }} mr-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" fill="currentColor">
                                        @if(strtolower(pathinfo($resource->file_name, PATHINFO_EXTENSION)) === 'pdf')
                                            <path d="M320 464c8.8 0 16-7.2 16-16V160H256c-17.7 0-32-14.3-32-32V48H64c-8.8 0-16 7.2-16 16V448c0 8.8 7.2 16 16 16H320zM0 64C0 28.7 28.7 0 64 0H229.5c17 0 33.3 6.7 45.3 18.7l90.5 90.5c12 12 18.7 28.3 18.7 45.3V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V64z"/>
                                        @else
                                            <path d="M392.8 1.2c-17-4.9-34.7 5-39.6 22l-128 448c-4.9 17 5 34.7 22 39.6s34.7-5 39.6-22l128-448c4.9-17-5-34.7-22-39.6zm80.6 120.1c-12.5 12.5-12.5 32.8 0 45.3L562.7 256l-89.4 89.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0l112-112c12.5-12.5 12.5-32.8 0-45.3l-112-112c-12.5-12.5-32.8-12.5-45.3 0zm-306.7 0c-12.5-12.5-32.8-12.5-45.3 0l-112 112c-12.5 12.5-12.5 32.8 0 45.3l112 112c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L77.3 256l89.4-89.4c12.5-12.5 12.5-32.8 0-45.3z"/>
                                        @endif
                                    </svg>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-800 mb-1">{{ $resource->title }}</h4>
                                        <p class="text-sm text-gray-600">{{ $resource->description }} • {{ $resource->file_size_formatted }}</p>
                                    </div>
                                </div>
                                
                                <div class="ml-6">
                                    <svg class="w-4 h-4 text-gray-400 hover:text-brand-purple transition-colors" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                        <path d="M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 242.7-73.4-73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l128-128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L288 274.7 288 32zM64 352c-35.3 0-64 28.7-64 64l0 32c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-32c0-35.3-28.7-64-64-64l-101.5 0-45.3 45.3c-25 25-65.5 25-90.5 0L165.5 352 64 352zm368 56a24 24 0 1 1 0 48 24 24 0 1 1 0-48z"/>
                                    </svg>
                                </div>
                                
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Sidebar -->
            <div class="hidden lg:block">
                <div class="glass-card rounded-2xl p-6 sticky top-8 animate-fade-in-up" style="animation-delay: 0.3s">
                    <h3 class="text-xl font-semibold brand-purple mb-4">Course Progress</h3>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Overall Progress</span>
                            <span class="text-sm font-semibold brand-purple" id="overall-progress">0%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gradient-brand h-2 rounded-full" id="progress-bar" style="width: 0%"></div>
                        </div>
                    </div>
                    
                    <div class="mt-6 space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Videos Completed</span>
                            <span class="font-semibold" id="completed-count">0/{{ $stats['total_videos'] }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Time Spent</span>
                            <span class="font-semibold" id="time-spent">0 min</span>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">Remaining</span>
                            <span class="font-semibold" id="time-remaining">{{ $stats['total_course_time'] }} min</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="font-semibold text-gray-800 mb-3">Quick Actions</h4>
                        <div class="space-y-2">
                            <button id="bookmark-btn" class="w-full text-left text-sm text-gray-600 hover:text-brand-purple transition-colors py-2">
                                <svg class="w-4 h-4 mr-2 inline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" fill="currentColor">
                                    <path d="M0 48V487.7C0 501.1 10.9 512 24.3 512c5 0 9.9-1.5 14-4.4L192 400 345.7 507.6c4.1 2.9 9 4.4 14 4.4c13.4 0 24.3-10.9 24.3-24.3V48c0-26.5-21.5-48-48-48H48C21.5 0 0 21.5 0 48z"/>
                                </svg>
                                <span>Bookmark Current Video</span>
                            </button>
                            
                            <button id="download-btn" class="w-full text-left text-sm text-gray-600 hover:text-brand-purple transition-colors py-2">
                                <svg class="w-4 h-4 mr-2 inline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                    <path d="M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 242.7-73.4-73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l128-128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L288 274.7 288 32zM64 352c-35.3 0-64 28.7-64 64l0 32c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-32c0-35.3-28.7-64-64-64l-101.5 0-45.3 45.3c-25 25-65.5 25-90.5 0L165.5 352 64 352zm368 56a24 24 0 1 1 0 48 24 24 0 1 1 0-48z"/>
                                </svg>
                                Download Resources
                            </button>
                            
                            
                            <button id="share-btn" class="w-full text-left text-sm text-gray-600 hover:text-brand-purple transition-colors py-2">
                                <svg class="w-4 h-4 mr-2 inline" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                    <path d="M307 34.8c-11.5 5.1-19 16.6-19 29.2l0 64-112 0C78.8 128 0 206.8 0 304C0 417.3 81.5 467.9 100.2 478.1c2.5 1.4 5.3 1.9 8.1 1.9c10.9 0 19.7-8.9 19.7-19.7c0-7.5-4.3-14.4-9.8-19.5C108.8 431.9 96 414.4 96 384c0-53 43-96 96-96l96 0 0 64c0 12.6 7.4 24.1 19 29.2s25 3 34.4-5.4l160-144c6.7-6.1 10.6-14.7 10.6-23.8s-3.8-17.7-10.6-23.8l-160-144c-9.4-8.5-22.9-10.6-34.4-5.4z"/>
                                </svg>
                                Share Course
                            </button>
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentVideoPlayer = null;
    let progressUpdateInterval = null;
    let lastProgressUpdate = 0;
    let courseId = null;
    let currentVideoId = null;
    let savedProgress = {};

    // Initialize course data
    function initializeCourse() {
        const firstVideo = document.querySelector('.video-item');
        if (firstVideo) {
            courseId = firstVideo.dataset.courseId;
            loadSavedProgress();
            loadLastWatchedVideo();
        }
    }

    // Load saved progress from localStorage
    function loadSavedProgress() {
        try {
            const saved = localStorage.getItem(`course_progress_${courseId}`);
            if (saved) {
                savedProgress = JSON.parse(saved);
                updateProgressUI();
            }
        } catch (error) {
            console.error('Error loading saved progress:', error);
            savedProgress = {};
        }
    }

    // Save progress to localStorage
    function saveProgress() {
        try {
            localStorage.setItem(`course_progress_${courseId}`, JSON.stringify(savedProgress));
        } catch (error) {
            console.error('Error saving progress:', error);
        }
    }

    // Load last watched video
    function loadLastWatchedVideo() {
        try {
            const lastWatched = localStorage.getItem(`last_video_${courseId}`);
            if (lastWatched) {
                const data = JSON.parse(lastWatched);
                const videoElement = document.querySelector(`[data-video-id="${data.videoId}"]`);
                if (videoElement) {
                    // Remove current-video class from all videos
                    document.querySelectorAll('.video-item').forEach(v => v.classList.remove('current-video'));
                    videoElement.classList.add('current-video');
                    loadVideo(courseId, data.videoId, data.title, data.currentTime);
                }
            }
        } catch (error) {
            console.error('Error loading last watched video:', error);
        }
    }

    // Save last watched video
    function saveLastWatchedVideo(videoId, title, currentTime = 0) {
        try {
            localStorage.setItem(`last_video_${courseId}`, JSON.stringify({
                videoId,
                title,
                currentTime,
                timestamp: Date.now()
            }));
        } catch (error) {
            console.error('Error saving last watched video:', error);
        }
    }

    // Update progress UI
    function updateProgressUI() {
        let completedVideos = 0;
        let totalWatchTime = 0;
        let totalVideos = document.querySelectorAll('.video-item').length;
        let totalCourseTime = 0;

        document.querySelectorAll('.video-item').forEach(item => {
            const videoId = item.dataset.videoId;
            const duration = parseInt(item.dataset.duration) || 0;
            totalCourseTime += duration;

            if (savedProgress[videoId]) {
                const progress = savedProgress[videoId];
                const progressCircle = item.querySelector('.progress-circle');
                const progressText = item.querySelector('.progress-text');
                
                if (progressCircle && progressText) {
                    progressCircle.style.setProperty('--progress', `${Math.round(progress.percentage)}%`);
                    progressText.textContent = `${Math.round(progress.percentage)}%`;
                }

                totalWatchTime += progress.watchTime || 0;
                if (progress.percentage >= 95) {
                    completedVideos++;
                }
            }
        });

        // Update overall progress
        const overallProgress = totalVideos > 0 ? (completedVideos / totalVideos) * 100 : 0;
        const overallProgressEl = document.getElementById('overall-progress');
        const progressBarEl = document.getElementById('progress-bar');
        const completedCountEl = document.getElementById('completed-count');
        const timeSpentEl = document.getElementById('time-spent');
        const timeRemainingEl = document.getElementById('time-remaining');

        if (overallProgressEl) overallProgressEl.textContent = `${Math.round(overallProgress)}%`;
        if (progressBarEl) progressBarEl.style.width = `${overallProgress}%`;
        if (completedCountEl) completedCountEl.textContent = `${completedVideos}/${totalVideos}`;
        if (timeSpentEl) timeSpentEl.textContent = `${Math.round(totalWatchTime / 60)} min`;
        if (timeRemainingEl) timeRemainingEl.textContent = `${Math.round((totalCourseTime * 60 - totalWatchTime) / 60)} min`;
    }

    // Video item click handler
    document.querySelectorAll('.video-item').forEach(item => {
        item.addEventListener('click', function() {
            const videoId = this.dataset.videoId;
            const courseId = this.dataset.courseId;
            const title = this.dataset.title;
            
            // Update current video selection
            document.querySelectorAll('.video-item').forEach(v => v.classList.remove('current-video'));
            this.classList.add('current-video');
            
            // Load new video
            loadVideo(courseId, videoId, title);
        });
    });

    // Load video function
    function loadVideo(courseId, videoId, title, startTime = 0) {
        currentVideoId = videoId;
        
        // Show loading state
        const videoWrapper = document.querySelector('.video-wrapper');
        if (!videoWrapper) return;

        videoWrapper.innerHTML = `
            <div class="flex items-center justify-center h-full text-center text-white bg-gray-900">
                <div>
                    <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-white mx-auto mb-4"></div>
                    <p>Loading video...</p>
                </div>
            </div>
        `;

        // Fetch video HTML
        fetch(`/general-course/${courseId}/video/${videoId}/player`)
            .then(response => response.text())
            .then(html => {
                videoWrapper.innerHTML = html;
                // Re-add the controls overlay
                const overlay = `
                    <div class="video-controls-overlay absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity duration-300 pointer-events-none">
                        <div class="flex items-center space-x-8 pointer-events-auto">
                            <button id="rewind-btn" class="bg-black/50 hover:bg-black/70 text-white rounded-full p-3 transition-all duration-200 transform hover:scale-110">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M11.99 5V1l-5 5 5 5V7c3.31 0 6 2.69 6 6s-2.69 6-6 6-6-2.69-6-6h-2c0 4.42 3.58 8 8 8s8-3.58 8-8-3.58-8-8-8z"/>
                                    <path d="M10.89 16h-.85v-3.26l-1.01.31v-.69l1.77-.63h.09V16zm2.15-1.58c0 .96.2 1.58.89 1.58s.89-.62.89-1.58-.2-1.58-.89-1.58-.89.62-.89 1.58zm-.19 0c0-1.39.48-2.24 1.08-2.24.6 0 1.08.85 1.08 2.24 0 1.39-.48 2.24-1.08 2.24-.6 0-1.08-.85-1.08-2.24z"/>
                                </svg>
                            </button>
                            <button id="fastforward-btn" class="bg-black/50 hover:bg-black/70 text-white rounded-full p-3 transition-all duration-200 transform hover:scale-110">
                                <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18 13c0 3.31-2.69 6-6 6s-6-2.69-6-6 2.69-6 6-6v4l5-5-5-5v4c-4.42 0-8 3.58-8 8s3.58 8 8 8 8-3.58 8-8h-2z"/>
                                    <path d="M10.89 16h-.85v-3.26l-1.01.31v-.69l1.77-.63h.09V16zm2.15-1.58c0 .96.2 1.58.89 1.58s.89-.62.89-1.58-.2-1.58-.89-1.58-.89.62-.89 1.58zm-.19 0c0-1.39.48-2.24 1.08-2.24.6 0 1.08.85 1.08 2.24 0 1.39-.48 2.24-1.08 2.24-.6 0-1.08-.85-1.08-2.24z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                `;
                videoWrapper.insertAdjacentHTML('beforeend', overlay);
                
                initializeVideoPlayer(videoId, courseId, startTime);
                setupVideoControls();
                saveLastWatchedVideo(videoId, title);
            })
            .catch(error => {
                console.error('Error loading video:', error);
                videoWrapper.innerHTML = `
                    <div class="flex items-center justify-center h-full text-center text-white bg-gray-900">
                        <div>
                            <svg class="w-16 h-16 mb-4 text-red-500" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                <path d="M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480L40 480c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-112c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z"/>
                            </svg>
                            <p>Error loading video. Please try again.</p>
                        </div>
                    </div>
                `;
            });
    }

    // Setup video control buttons
    function setupVideoControls() {
        const rewindBtn = document.getElementById('rewind-btn');
        const fastforwardBtn = document.getElementById('fastforward-btn');

        if (rewindBtn) {
            rewindBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                seekVideo(-10);
            });
        }

        if (fastforwardBtn) {
            fastforwardBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                seekVideo(10);
            });
        }
    }

    // Seek video function
    function seekVideo(seconds) {
        const videoElement = document.getElementById('video-player');
        if (videoElement) {
            if (currentVideoPlayer && typeof currentVideoPlayer.currentTime === 'function') {
                // Video.js player
                const newTime = Math.max(0, Math.min(currentVideoPlayer.duration(), currentVideoPlayer.currentTime() + seconds));
                currentVideoPlayer.currentTime(newTime);
            } else if (videoElement.tagName === 'VIDEO') {
                // Native video element
                const newTime = Math.max(0, Math.min(videoElement.duration, videoElement.currentTime + seconds));
                videoElement.currentTime = newTime;
            }
        }
    }

    // Initialize video player
    function initializeVideoPlayer(videoId, courseId, startTime = 0) {
        const videoElement = document.getElementById('video-player');
        if (!videoElement) return;

        // Load saved progress for this video
        const savedVideoProgress = savedProgress[videoId];
        const resumeTime = savedVideoProgress ? savedVideoProgress.currentTime : startTime;

        // Initialize Video.js if available
        if (typeof videojs !== 'undefined' && videoElement.tagName === 'VIDEO') {
            currentVideoPlayer = videojs('video-player', {
                fluid: true,
                responsive: true,
                playbackRates: [0.5, 1, 1.25, 1.5, 2]
            });

            currentVideoPlayer.ready(function() {
                if (resumeTime > 0) {
                    this.currentTime(resumeTime);
                }
            });

            // Track progress
            currentVideoPlayer.on('timeupdate', function() {
                const currentTime = this.currentTime();
                const duration = this.duration();
                
                if (duration > 0) {
                    const progressPercentage = (currentTime / duration) * 100;
                    throttledUpdateProgress(videoId, courseId, Math.round(currentTime), progressPercentage, currentTime);
                }
            });

            currentVideoPlayer.on('pause', function() {
                const currentTime = this.currentTime();
                saveLastWatchedVideo(videoId, document.querySelector('.current-video')?.dataset.title || '', currentTime);
            });

            currentVideoPlayer.on('ended', function() {
                // Mark video as completed
                updateProgress(videoId, courseId, this.duration(), 100, this.duration());
                // Auto-play next video
                playNextVideo();
            });

        } else {
            // Fallback for native video element or iframe
            if (videoElement.tagName === 'VIDEO') {
                setTimeout(() => {
                    if (resumeTime > 0) {
                        videoElement.currentTime = resumeTime;
                    }
                }, 1000);

                videoElement.addEventListener('timeupdate', function() {
                    const currentTime = this.currentTime;
                    const duration = this.duration;
                    
                    if (duration > 0) {
                        const progressPercentage = (currentTime / duration) * 100;
                        throttledUpdateProgress(videoId, courseId, Math.round(currentTime), progressPercentage, currentTime);
                    }
                });

                videoElement.addEventListener('pause', function() {
                    const currentTime = this.currentTime;
                    saveLastWatchedVideo(videoId, document.querySelector('.current-video')?.dataset.title || '', currentTime);
                });

                videoElement.addEventListener('ended', function() {
                    // Mark video as completed
                    updateProgress(videoId, courseId, this.duration, 100, this.duration);
                    // Auto-play next video
                    playNextVideo();
                });
            }
        }
    }

    // Play next video function
    function playNextVideo() {
        const currentVideo = document.querySelector('.current-video');
        if (!currentVideo) return;

        let nextVideo = currentVideo.nextElementSibling;
        
        // If no next video in current module, try next module
        if (!nextVideo || !nextVideo.classList.contains('video-item')) {
            const currentModule = currentVideo.closest('.module-dropdown');
            const nextModule = currentModule?.closest('.glass-card')?.nextElementSibling?.querySelector('.module-dropdown');
            if (nextModule) {
                nextVideo = nextModule.querySelector('.video-item');
            }
        }

        if (nextVideo && nextVideo.classList.contains('video-item')) {
            // Delay to show completion state
            setTimeout(() => {
                nextVideo.click();
            }, 2000);
        }
    }

    // Throttled update progress function
    function throttledUpdateProgress(videoId, courseId, watchTime, progressPercentage, currentTime) {
        const now = Date.now();
        if (now - lastProgressUpdate < 5000) return; // Update every 5 seconds
        
        lastProgressUpdate = now;
        updateProgress(videoId, courseId, watchTime, progressPercentage, currentTime);
    }

    // Update progress function
    function updateProgress(videoId, courseId, watchTime, progressPercentage, currentTime) {
        // Update local storage immediately
        savedProgress[videoId] = {
            percentage: progressPercentage,
            watchTime: watchTime,
            currentTime: currentTime,
            isCompleted: progressPercentage >= 95,
            lastWatched: new Date().toISOString()
        };
        
        saveProgress();
        updateProgressUI();
        
        // Update server
        fetch(`/general-course/${courseId}/video/${videoId}/progress`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({
                progress_percentage: progressPercentage,
                watch_time: watchTime,
                current_time: currentTime
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Progress updated successfully');
            }
        })
        .catch(error => {
            console.error('Error updating progress on server:', error);
        });
    }

    // Module toggle functionality
    document.querySelectorAll('.module-toggle').forEach(toggle => {
        toggle.addEventListener('click', function() {
            const moduleId = this.dataset.module;
            const dropdown = document.getElementById(moduleId);
            const chevron = this.querySelector('.chevron');
            
            if (dropdown.classList.contains('open')) {
                dropdown.classList.remove('open');
                chevron.style.transform = 'rotate(0deg)';
            } else {
                dropdown.classList.add('open');
                chevron.style.transform = 'rotate(180deg)';
            }
        });
    });

    // Document item click handler
    document.querySelectorAll('.document-item').forEach(item => {
        item.addEventListener('click', function() {
            const resourceId = this.dataset.resourceId;
            const title = this.dataset.title;
            
            // Create download link
            const downloadUrl = `/course/resource/${resourceId}/download`;
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = title;
            link.style.display = 'none';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    });

    // Quick action handlers
    document.getElementById('bookmark-btn')?.addEventListener('click', function() {
        if (currentVideoId) {
            const bookmarks = JSON.parse(localStorage.getItem(`bookmarks_${courseId}`) || '[]');
            const currentVideo = document.querySelector('.current-video');
            const videoTitle = currentVideo?.dataset.title || 'Unknown Video';
            
            const bookmark = {
                videoId: currentVideoId,
                title: videoTitle,
                timestamp: Date.now(),
                currentTime: getCurrentVideoTime()
            };
            
            bookmarks.push(bookmark);
            localStorage.setItem(`bookmarks_${courseId}`, JSON.stringify(bookmarks));
            
            // Show feedback
            showNotification('Video bookmarked successfully!');
        }
    });

    document.getElementById('download-btn')?.addEventListener('click', function() {
        // Trigger download of all resources
        document.querySelectorAll('.document-item').forEach(item => {
            item.click();
        });
    });

    document.getElementById('share-btn')?.addEventListener('click', function() {
        const shareUrl = window.location.href;
        
        if (navigator.share) {
            navigator.share({
                title: document.title,
                url: shareUrl
            });
        } else {
            // Fallback: copy to clipboard
            navigator.clipboard.writeText(shareUrl).then(() => {
                showNotification('Course link copied to clipboard!');
            });
        }
    });

    // Utility functions
    function getCurrentVideoTime() {
        if (currentVideoPlayer && typeof currentVideoPlayer.currentTime === 'function') {
            return currentVideoPlayer.currentTime();
        }
        
        const videoElement = document.getElementById('video-player');
        if (videoElement && videoElement.tagName === 'VIDEO') {
            return videoElement.currentTime;
        }
        
        return 0;
    }

    function showNotification(message) {
        // Create notification element
        const notification = document.createElement('div');
        notification.className = 'fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300';
        notification.textContent = message;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(full)';
            setTimeout(() => {
                document.body.removeChild(notification);
            }, 300);
        }, 3000);
    }

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return;
        
        switch(e.key) {
            case ' ':
                e.preventDefault();
                togglePlayPause();
                break;
            case 'ArrowLeft':
                e.preventDefault();
                seekVideo(-10);
                break;
            case 'ArrowRight':
                e.preventDefault();
                seekVideo(10);
                break;
            case 'f':
                e.preventDefault();
                toggleFullscreen();
                break;
            case 'm':
                e.preventDefault();
                toggleMute();
                break;
        }
    });

    function togglePlayPause() {
        if (currentVideoPlayer && typeof currentVideoPlayer.paused === 'function') {
            if (currentVideoPlayer.paused()) {
                currentVideoPlayer.play();
            } else {
                currentVideoPlayer.pause();
            }
        } else {
            const videoElement = document.getElementById('video-player');
            if (videoElement && videoElement.tagName === 'VIDEO') {
                if (videoElement.paused) {
                    videoElement.play();
                } else {
                    videoElement.pause();
                }
            }
        }
    }

    function toggleFullscreen() {
        const videoWrapper = document.querySelector('.video-wrapper');
        if (videoWrapper) {
            if (document.fullscreenElement) {
                document.exitFullscreen();
            } else {
                videoWrapper.requestFullscreen();
            }
        }
    }

    function toggleMute() {
        if (currentVideoPlayer && typeof currentVideoPlayer.muted === 'function') {
            currentVideoPlayer.muted(!currentVideoPlayer.muted());
        } else {
            const videoElement = document.getElementById('video-player');
            if (videoElement && videoElement.tagName === 'VIDEO') {
                videoElement.muted = !videoElement.muted;
            }
        }
    }

    // Cleanup function
    function cleanup() {
        if (progressUpdateInterval) {
            clearInterval(progressUpdateInterval);
        }
        
        if (currentVideoPlayer && typeof currentVideoPlayer.dispose === 'function') {
            currentVideoPlayer.dispose();
        }
    }

    // Initialize course when page loads
    initializeCourse();

    // Save progress before page unload
    window.addEventListener('beforeunload', function() {
        if (currentVideoId) {
            const currentTime = getCurrentVideoTime();
            const currentVideoTitle = document.querySelector('.current-video')?.dataset.title || '';
            saveLastWatchedVideo(currentVideoId, currentVideoTitle, currentTime);
        }
        cleanup();
    });
});
</script>