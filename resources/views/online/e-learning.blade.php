@extends('layouts.app')

@section('title', 'El Royalithos | E-Learning')
@section('content')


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


    /*-------------HERO IMAGE--------------*/

    .hero-bg {
            background-image: url('https://images.unsplash.com/photo-1603532648955-039310d9ed75?q=1920&h=1080&fit=crop&crop=center');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            /* Mobile and tablet: 70vh */
            min-height: 70vh;
        }

        /* Desktop: 100vh */
        @media (min-width: 1024px) {
            .hero-bg {
                min-height: 100vh;
            }
        }

        .hero-overlay {
            background: rgba(0, 0, 0, 0.6);
        }



    
    .instructor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }
    
    @media (min-width: 768px) {
        .instructor-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (min-width: 1024px) {
        .instructor-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
    
    .faq-item {
        transition: all 0.3s ease;
    }
    
    .faq-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    
    .faq-content.active {
        max-height: 500px;
    }
    
    .rotate-180 {
        transform: rotate(180deg);
    }


    /*------------course display------------*/


    .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        @media (min-width: 768px) {
            .course-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        @media (min-width: 1024px) {
            .course-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        
        .course-card {
            transition: transform 0.3s ease;
            overflow: hidden;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
        }
        
        .course-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }


        /*-------------GENERAL COURSE DISPLAY--------*/

        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-enter {
            animation: modalEnter 0.3s ease-out;
        }

        @keyframes modalEnter {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .course-card {
            transition: all 0.3s ease;
        }

        .course-card:hover {
            transform: translateY(-5px);
        }

        .hidden-courses {
            display: none;
        }

        .show-courses {
            display: block;
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notification-slide {
            min-width: 300px;
            max-width: 400px;
        }



        





</style>


    <section class="relative hero-bg flex items-center justify-center">
        <!-- Dark Overlay -->
        <div class="absolute inset-0 hero-overlay"></div>
        
        <!-- Hero Content -->
        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="mb-8 animate-slide-in">
                <ol class="flex items-center justify-center space-x-2 text-sm text-white/80">
                    <li>
                        <a href="/" class="hover:text-white transition-colors duration-300">Home</a>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-white font-medium">E-Learning</span>
                    </li>
                </ol>
            </nav>

            <!-- Main Title -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-white mb-6 animate-fade-in-up">
                E-Learning
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed animate-fade-in-up max-w-2xl mx-auto">
                Culinary wisdom, cooking techniques, and chef-led tutorials — all in one place.
            </p>

            <!-- Decorative Line -->
            <div class="flex items-center justify-center mb-8 animate-fade-in-up">
                <div class="h-px bg-white/30 w-16"></div>
                <div class="w-3 h-3 bg-gradient-brand rounded-full mx-4"></div>
                <div class="h-px bg-white/30 w-16"></div>
            </div>

           
        </div>

        
    </section>


    <!---------------------------COURSE DISPLAY---------------->

    <section class="py-16 px-4">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold text-gradient-brand font-playfair mb-4">Featured Culinary Courses</h2>
            <p class="text-gray-600 text-lg">Master the art of cooking with our expert-led courses</p>
        </div>
        
        <div class="course-grid">
            @foreach($featuredCourses as $course)
                <div class="course-card bg-white border border-gray-200">
                    <img src="{{ $course->course_image ? asset('storage/' . $course->course_image) : 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=200&fit=crop&crop=center' }}" 
                         alt="{{ $course->title }}" 
                         class="course-image">
                    
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-800 mb-2 font-poppins">{{ $course->title }}</h3>
                        <p class="text-gray-600 mb-4 font-inter">by {{ $course->instructor_name }}</p>
                        
                        <!-- Rating Display -->
                        @if($course->rating > 0)
                            <div class="flex items-center mb-3">
                                <div class="flex text-yellow-400 text-sm mr-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= floor($course->rating) ? 'fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-600">{{ number_format($course->rating, 1) }} ({{ $course->rating_count }})</span>
                            </div>
                        @endif
                        
                        <!-- Price Display with Currency Conversion -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl font-bold brand-purple">
                                    {{ $course->currency_symbol }}{{ number_format($course->display_price, in_array($course->display_currency, ['NGN', 'GHS']) ? 0 : 2) }}
                                </span>
                                
                                @if(isset($course->display_original_price) && $course->display_original_price > $course->display_price)
                                    <span class="text-gray-500 line-through text-sm">
                                        {{ $course->original_currency_symbol }}{{ number_format($course->display_original_price, in_array($course->display_currency, ['NGN', 'GHS']) ? 0 : 2) }}
                                    </span>
                                    
                                    <!-- Discount Badge -->
                                    @php
                                        $discountPercentage = round((($course->display_original_price - $course->display_price) / $course->display_original_price) * 100);
                                    @endphp
                                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded">
                                        {{ $discountPercentage }}% OFF
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Course Stats -->
                        <div class="flex items-center text-sm text-gray-600 mb-4 space-x-4">
                            @if($course->total_duration)
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $course->total_duration_formatted }}
                                </div>
                            @endif
                            
                            @if($course->modules->count() > 0)
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    {{ $course->modules->count() }} {{ Str::plural('module', $course->modules->count()) }}
                                </div>
                            @endif
                        </div>
                        
                        <!-- View Details Button -->
                        <a href="{{ route('e-courses.show', $course->slug) }}" 
                           class="w-full bg-gradient-brand text-white py-3 px-6 font-semibold hover:bg-gradient-brand-reverse hover:shadow-lg transition-all duration-300 text-center block rounded-lg">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        
        @if($featuredCourses->isEmpty())
            <div class="text-center py-12">
                <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">Coming Soon</h3>
                <p class="text-gray-500">Check back soon for exciting new culinary courses!</p>
            </div>
        @endif
    </div>
</section>

<!-- All Courses Section (if you want to show all courses) -->
@if(isset($allCourses) && $allCourses->isNotEmpty())
<section class="py-16 px-4 bg-gray-50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold text-gradient-brand font-playfair mb-4">All Courses</h2>
            <p class="text-gray-600 text-lg">Explore our complete collection of culinary courses</p>
        </div>
        
        <div class="course-grid">
            @foreach($allCourses as $course)
                <div class="course-card bg-white border border-gray-200">
                    <img src="{{ $course->course_image ? asset('storage/' . $course->course_image) : 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=200&fit=crop&crop=center' }}" 
                         alt="{{ $course->title }}" 
                         class="course-image">
                    
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-800 mb-2 font-poppins">{{ $course->title }}</h3>
                        <p class="text-gray-600 mb-4 font-inter">by {{ $course->instructor_name }}</p>
                        
                        <!-- Rating Display -->
                        @if($course->rating > 0)
                            <div class="flex items-center mb-3">
                                <div class="flex text-yellow-400 text-sm mr-2">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= floor($course->rating) ? 'fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 20 20">
                                            <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-600">{{ number_format($course->rating, 1) }} ({{ $course->rating_count }})</span>
                            </div>
                        @endif
                        
                        <!-- Price Display -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center space-x-2">
                                <span class="text-2xl font-bold brand-purple">
                                    {{ $course->currency_symbol }}{{ number_format($course->display_price, in_array($course->display_currency, ['NGN', 'GHS']) ? 0 : 2) }}
                                </span>
                                
                                @if(isset($course->display_original_price) && $course->display_original_price > $course->display_price)
                                    <span class="text-gray-500 line-through text-sm">
                                        {{ $course->original_currency_symbol }}{{ number_format($course->display_original_price, in_array($course->display_currency, ['NGN', 'GHS']) ? 0 : 2) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- View Details Button -->
                        <a href="{{ route('courses.show', $course->slug) }}" 
                           class="w-full bg-gradient-brand text-white py-3 px-6 font-semibold hover:bg-gradient-brand-reverse hover:shadow-lg transition-all duration-300 text-center block rounded-lg">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif



    <script>
        // Add hover effects and interactions
        document.querySelectorAll('.course-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Button click handler
        document.querySelectorAll('button').forEach(button => {
            button.addEventListener('click', function() {
                const courseTitle = this.closest('.course-card').querySelector('h3').textContent;
                alert(`Viewing details for: ${courseTitle}`);
            });
        });
    </script>


    @endsection