@extends('layouts.dashhead')
    
@section('title', 'My Learning Dashboard')

@section('content')
<body class="bg-gray-50 font-inter">

    <style>
        .brand-purple { color: #a22a72; }
        .bg-brand-purple { background-color: #a22a72; }
        .border-brand-purple { border-color: #a22a72; }
        .brand-red { color: #e31f21; }
        .bg-brand-red { background-color: #e31f21; }
        .hover\:text-brand-purple:hover { color: #a22a72; }
        .hover\:bg-brand-purple:hover { background-color: #a22a72; }
        .bg-gradient-brand { background: linear-gradient(to right, #a22a72, #e31f21); }
        .hover\:bg-gradient-brand-reverse:hover { background: linear-gradient(to right, #e31f21, #a22a72); }
        .text-gradient-brand { 
            background: linear-gradient(to right, #a22a72, #e31f21);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
        
        .progress-bar {
            background: linear-gradient(to right, #a22a72 var(--progress, 0%), #e5e7eb var(--progress, 0%));
        }
    </style>

    <!-- Fixed Header -->
    <!-- Fixed Header -->


<!-- Main Content -->
<main class="pt-20 pb-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Dashboard Navigation -->
<div class="mb-8 px-4">
    <nav class="flex flex-wrap md:flex-nowrap md:space-x-6 border-b border-gray-200 overflow-x-auto no-scrollbar">
        <button onclick="showSection('dashboard')" class="nav-btn py-2 px-4 border-b-2 border-brand-purple text-brand-purple font-medium whitespace-nowrap">
            Dashboard
        </button>
        <button onclick="showSection('courses')" class="nav-btn py-2 px-4 border-b-2 border-transparent text-gray-500 hover:text-brand-purple whitespace-nowrap">
            My Learning
        </button>
        <a href="{{ route('e-learning.index') }}" class="nav-btn py-2 px-4 border-b-2 border-transparent text-gray-500 hover:text-brand-purple font-medium whitespace-nowrap">
            E-Courses
        </a>
        <button onclick="showSection('profile')" class="nav-btn py-2 px-4 border-b-2 border-transparent text-gray-500 hover:text-brand-purple whitespace-nowrap">
            Profile
        </button>
        <button onclick="showSection('password')" class="nav-btn py-2 px-4 border-b-2 border-transparent text-gray-500 hover:text-brand-purple whitespace-nowrap">
            Password
        </button>
    </nav>
</div>


        <!-- Dashboard Section -->
        <div id="dashboard-section" class="section">
            <!-- Page Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Available Courses</h1>
                <p class="text-gray-600">Explore new courses to expand your knowledge</p>
            </div>

            <!-- Course Statistics -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-600 mr-4">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" fill="currentColor">
                                <path d="M96 0C43 0 0 43 0 96L0 416c0 53 43 96 96 96l288 0 32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64c17.7 0 32-14.3 32-32l0-320c0-17.7-14.3-32-32-32L384 0 96 0zm0 384l256 0 0 64L96 448c-17.7 0-32-14.3-32-32s14.3-32 32-32zm32-240c0-8.8 7.2-16 16-16l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16zm16 48l192 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-192 0c-8.8 0-16-7.2-16-16s7.2-16 16-16z"/>
                            </svg>
                        </div>
                        
                        <div>
                            <p class="text-sm font-medium text-gray-600">Available Courses</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $availableCourses->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-600 mr-4">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                            </svg>
                        </div>
                        
                        <div>
                            <p class="text-sm font-medium text-gray-600">Enrolled Courses</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $enrolledCourses->count() }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-purple-100 text-purple-600 mr-4">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" fill="currentColor">
                                <path d="M320 32c-8.1 0-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6l57.9 20.9C57.3 229.3 48 259.8 48 291.9l0 28.1c0 28.4-10.8 57.7-22.3 80.8c-6.5 13-13.9 25.8-22.5 37.6C0 442.7-.9 448.3 .9 453.4s6 8.9 11.2 10.2l64 16c4.2 1.1 8.7 .3 12.4-2s6.3-6.1 7.1-10.4c8.6-42.8 4.3-81.2-2.1-108.7C90.3 344.3 86 329.8 80 316.5l0-24.6c0-30.2 10.2-58.7 27.9-81.5c12.9-15.5 29.6-28 49.2-35.7l157-61.7c8.2-3.2 17.5 .8 20.7 9s-.8 17.5-9 20.7l-157 61.7c-12.4 4.9-23.3 12.4-32.2 21.6l159.6 57.6c7.6 2.7 15.6 4.1 23.7 4.1s16.1-1.4 23.7-4.1L624.2 182.6c9.5-3.4 15.8-12.5 15.8-22.6s-6.3-19.1-15.8-22.6L343.7 36.1C336.1 33.4 328.1 32 320 32zM128 408c0 35.3 86 72 192 72s192-36.7 192-72L496.7 262.6 354.5 314c-11.1 4-22.8 6-34.5 6s-23.5-2-34.5-6L143.3 262.6 128 408z"/>
                            </svg>
                        </div>
                        
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Courses</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $availableCourses->count() + $enrolledCourses->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enrolled Courses Section -->
            @if($enrolledCourses->count() > 0)
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">Your Enrolled Courses</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @foreach($enrolledCourses as $enrollment)
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                <div class="flex items-center mb-2">
                                    <img src="{{ $enrollment->course->course_image ? asset('storage/' . $enrollment->course->course_image) : 'https://via.placeholder.com/60x45' }}" 
                                         alt="{{ $enrollment->course->title }}" 
                                         class="w-12 h-9 object-cover rounded mr-3">
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900 text-sm line-clamp-1">{{ $enrollment->course->title }}</h4>
                                        <span class="text-green-600 text-xs font-medium flex items-center">
                                            <svg class="w-3 h-3 mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" fill="currentColor">
                                                <path d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z"/>
                                            </svg>
                                            Enrolled
                                        </span>
                                    </div>
                                    
                                </div>
                                
                                <!-- Progress Bar -->
                                <div class="mb-3">
                                    <div class="flex justify-between text-xs text-gray-600 mb-1">
                                        <span>Progress</span>
                                        <span>{{ $enrollment->current_progress ?? $enrollment->progress_percentage ?? 0 }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-green-600 h-2 rounded-full" 
                                             style="width: {{ $enrollment->current_progress ?? $enrollment->progress_percentage ?? 0 }}%"></div>
                                    </div>
                                </div>
                                
                                <a href="{{ route('e-courses.learn', $enrollment->course->slug) }}" 
                                   class="text-green-700 hover:text-green-800 font-medium text-sm">
                                    Continue Learning →
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Available Courses Section -->
            @if($availableCourses->count() > 0)
                <div class="mb-12">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6">New Courses for You</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($availableCourses as $course)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                                <div class="relative">
                                    <img src="{{ $course->course_image ? asset('storage/' . $course->course_image) : 'https://via.placeholder.com/400x200' }}" 
                                         alt="{{ $course->title }}" 
                                         class="w-full h-48 object-cover">
                                    
                                    @if($course->display_original_price && $course->display_original_price > $course->display_price)
                                        <div class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-sm font-medium">
                                            Sale
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="p-6">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm text-gray-500">{{ $course->modules->count() }} modules</span>
                                        <div class="flex items-center text-yellow-400">
                                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor">
                                                <path d="M316.9 18C311.6 7 300.4 0 288.1 0s-23.4 7-28.8 18L195 150.3 51.4 171.5c-12 1.8-22 10.2-25.7 21.7s-.7 24.2 7.9 32.7L137.8 329 113.2 474.7c-2 12 3 24.2 12.9 31.3s23 8 33.8 2.3l128.3-68.5 128.3 68.5c10.8 5.7 23.9 4.9 33.8-2.3s14.9-19.3 12.9-31.3L438.5 329 542.7 225.9c8.6-8.5 11.7-21.2 7.9-32.7s-13.7-19.9-25.7-21.7L381.2 150.3 316.9 18z"/>
                                            </svg>
                                            <span class="ml-1 text-sm text-gray-600">{{ number_format($course->average_rating, 1) }}</span>
                                            <span class="ml-1 text-sm text-gray-500">({{ $course->reviews->count() }})</span>
                                        </div>
                                    </div>
                                    
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">{{ $course->title }}</h3>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $course->description }}</p>
                                    
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-2">
                                            @if($course->display_original_price && $course->display_original_price > $course->display_price)
                                                <span class="text-lg font-bold text-gray-900">
                                                    {{ $course->currency_symbol }}{{ number_format($course->display_price, 2) }}
                                                </span>
                                                <span class="text-sm text-gray-500 line-through">
                                                    {{ $course->original_currency_symbol ?? $course->currency_symbol }}{{ number_format($course->display_original_price, 2) }}
                                                </span>
                                            @else
                                                <span class="text-lg font-bold text-gray-900">
                                                    {{ $course->currency_symbol }}{{ number_format($course->display_price, 2) }}
                                                </span>
                                            @endif
                                        </div>
                                        
                                        <a href="{{ route('dashboard.courses.show', $course->slug) }}" 
                                           class="bg-gradient-brand text-white px-4 py-2 rounded-md hover:bg-gradient-brand-reverse font-medium text-sm">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="text-center py-12 bg-white rounded-lg shadow-md">
                    <div class="mb-4">
                        <svg class="w-24 h-24 text-gray-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" fill="currentColor">
                            <path d="M249.6 471.5c10.8 3.8 22.4-4.1 22.4-15.5l0-377.4c0-4.2-1.6-8.4-5-11C247.4 52 202.4 32 144 32C93.5 32 46.3 45.3 18.1 56.1C6.8 60.5 0 71.7 0 83.8L0 454.1c0 11.9 12.8 20.2 24.1 16.5C55.6 460.1 105.5 448 144 448c33.9 0 79 14 105.6 23.5zm76.8 0C353 462 398.1 448 432 448c38.5 0 88.4 12.1 119.9 22.6c11.3 3.8 24.1-4.6 24.1-16.5l0-370.3c0-12.1-6.8-23.3-18.1-27.6C529.7 45.3 482.5 32 432 32c-58.4 0-103.4 20-123 35.6c-3.3 2.6-5 6.8-5 11L304 456c0 11.4 11.7 19.3 22.4 15.5z"/>
                        </svg>
                    </div>
                    
                    <h3 class="text-xl font-medium text-gray-900 mb-2">All Caught Up!</h3>
                    <p class="text-gray-600 mb-6">You've enrolled in all available courses. Check back later for new content.</p>
                </div>
            @endif
        </div>

        <!-- My Learning Section -->
        <div id="courses-section" class="section hidden">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">My Learning</h1>
            
            @if($enrolledCourses->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($enrolledCourses as $enrollment)
                        @php
                            $course = $enrollment->course;
                            // Use real-time progress from video watch progress
                            $progress = $enrollment->current_progress ?? $enrollment->getCurrentProgress();
                        @endphp
                        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                            <div class="flex p-4">
                                <div class="flex-shrink-0">
                                    <img src="{{ $course->course_image ? asset('storage/' . $course->course_image): 'https://via.placeholder.com/80x60' }}" 
                                        alt="{{ $course->title }}" 
                                        class="w-20 h-15 object-cover rounded">
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $course->title }}</h3>
                                    <div class="mb-2">
                                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                                            <span>Progress</span>
                                            <span>{{ $progress }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            <div class="bg-gradient-brand h-2 rounded-full transition-all duration-300" style="width: {{ $progress }}%"></div>
                                        </div>
                                    </div>
                                    <div class="flex flex-col space-y-1">
                                        <a href="{{ route('e-courses.learn', $course->slug) }}" 
                                        class="text-brand-purple hover:text-brand-red font-medium text-sm">
                                            {{ $progress >= 100 ? 'Review Course' : 'Continue Learning' }}
                                        </a>
                                        @if($progress >= 100 || $enrollment->isCompleted())
                                            <span class="text-green-600 text-xs font-medium">✓ Completed</span>
                                        @elseif($progress > 0)
                                            <span class="text-blue-600 text-xs font-medium">In Progress</span>
                                        @else
                                            <span class="text-gray-500 text-xs font-medium">Not Started</span>
                                        @endif
                                    </div>
                                    <div class="mt-2 text-xs text-gray-500">
                                        Enrolled: {{ $enrollment->enrolled_at->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="mb-4">
                        <svg class="w-24 h-24 text-gray-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512" fill="currentColor">
                            <path d="M320 32c-8.1 0-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6l57.9 20.9C57.3 229.3 48 259.8 48 291.9l0 28.1c0 28.4-10.8 57.7-22.3 80.8c-6.5 13-13.9 25.8-22.5 37.6C0 442.7-.9 448.3 .9 453.4s6 8.9 11.2 10.2l64 16c4.2 1.1 8.7 .3 12.4-2s6.3-6.1 7.1-10.4c8.6-42.8 4.3-81.2-2.1-108.7C90.3 344.3 86 329.8 80 316.5l0-24.6c0-30.2 10.2-58.7 27.9-81.5c12.9-15.5 29.6-28 49.2-35.7l157-61.7c8.2-3.2 17.5 .8 20.7 9s-.8 17.5-9 20.7l-157 61.7c-12.4 4.9-23.3 12.4-32.2 21.6l159.6 57.6c7.6 2.7 15.6 4.1 23.7 4.1s16.1-1.4 23.7-4.1L624.2 182.6c9.5-3.4 15.8-12.5 15.8-22.6s-6.3-19.1-15.8-22.6L343.7 36.1C336.1 33.4 328.1 32 320 32zM128 408c0 35.3 86 72 192 72s192-36.7 192-72L496.7 262.6 354.5 314c-11.1 4-22.8 6-34.5 6s-23.5-2-34.5-6L143.3 262.6 128 408z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-medium text-gray-900 mb-2">No courses yet</h3>
                    <p class="text-gray-600 mb-6">Start your learning journey by enrolling in a course.</p>
                    <a href="{{ route('e-learning.index') }}" 
                    class="bg-gradient-brand text-white px-6 py-3 rounded-md hover:bg-gradient-brand-reverse font-medium inline-block">
                        Browse Courses
                    </a>
                </div>
            @endif
        </div>

        <!-- Profile Section -->
        <div id="profile-section" class="section hidden">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Profile Settings</h1>
            
            <div class="bg-white rounded-lg shadow-md p-6 max-w-2xl">
                <div class="flex items-center mb-6">
                    <div class="w-20 h-20 bg-gradient-brand rounded-full flex items-center justify-center mr-6">
                        <span class="text-white font-bold text-2xl">
                            {{ substr($userProfile->full_name ?? $userProfile->name ?? Auth::user()->name ?? 'U', 0, 1) }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-xl font-semibold text-gray-900">{{ $userProfile->full_name ?? $userProfile->name ?? Auth::user()->name ?? 'User' }}</h3>
                        <p class="text-gray-600">Student</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" 
                               name="name"
                               value="{{ old('name', $userProfile->full_name ?? $userProfile->name ?? Auth::user()->name ?? '') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" 
                               name="email"
                               value="{{ old('email', $userProfile->email ?? Auth::user()->email ?? '') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input type="tel" 
                               name="phone"
                               value="{{ old('phone', $userProfile->phone ?? Auth::user()->phone ?? '') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bio</label>
                        <textarea rows="3" 
                                  name="bio"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent @error('bio') border-red-500 @enderror" 
                                  placeholder="Tell us about yourself...">{{ old('bio', $userProfile->bio ?? Auth::user()->bio ?? '') }}</textarea>
                        @error('bio')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="bg-gradient-brand text-white px-6 py-2 rounded-md hover:bg-gradient-brand-reverse font-medium">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Password Section -->
        <div id="password-section" class="section hidden">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Change Password</h1>
            
            <div class="bg-white rounded-lg shadow-md p-6 max-w-md">
                <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                        <input type="password" 
                               name="current_password"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent @error('current_password') border-red-500 @enderror">
                        @error('current_password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <input type="password" 
                               name="password"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                        <input type="password" 
                               name="password_confirmation"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent">
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" class="bg-gradient-brand text-white px-6 py-2 rounded-md hover:bg-gradient-brand-reverse font-medium">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>


<style>
    .line-clamp-1 {
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .line-clamp-3 {
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
</body>
@endsection