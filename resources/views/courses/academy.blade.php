@extends('layouts.app')

@section('title', 'El Royalithos | Academy')
@section('content')

    <style>


        /*-------------HERO IMAGE--------------*/

            .hero-bg {
                    background-image: url('/image/corimage.jpg');
                    background-size: cover;
                    background-position: center;
                    background-repeat: no-repeat;
                    /* Mobile and tablet: 70vh */
                    min-height: 70vh;
                }

                /* Desktop: 100vh */
                /* Desktop: 100vh with adjusted background position */
                @media (min-width: 1024px) {
                    .hero-bg {
                        min-height: 100vh;
                        background-position: center top; /* or just 'top' */
                    }
                }

                .hero-overlay {
                    background: rgba(0, 0, 0, 0.6);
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
                        <span class="text-white font-medium">Academy</span>
                    </li>
                </ol>
            </nav>

            <!-- Main Title -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-white mb-6 animate-fade-in-up">
                Academy
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed animate-fade-in-up max-w-2xl mx-auto">
                Learn from the kitchen masters — from basics to brilliance.
            </p>

            <!-- Decorative Line -->
            <div class="flex items-center justify-center mb-8 animate-fade-in-up">
                <div class="h-px bg-white/30 w-16"></div>
                <div class="w-3 h-3 bg-gradient-brand rounded-full mx-4"></div>
                <div class="h-px bg-white/30 w-16"></div>
            </div>

           
        </div>

        
    </section>


    <!-- Catering Courses Section (academy.blade.php)-->
    <!-- Catering Courses Section (academy.blade.php)-->
<section id="course-section" class="bg-gray-50 py-16 md:py-20 lg:py-24 bg-white relative ">
    <!-- Background Pattern -->
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Section Header -->
        <div class="text-center mb-12 lg:mb-16 " id="header">
            <div class="mb-4">
                <span class="inline-block px-6 py-2 bg-gradient-brand text-white text-sm font-semibold uppercase tracking-widest font-inter">
                    OUR COURSES
                </span>
            </div>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-medium text-gray-900 mb-4 font-playfair" style="font-family: 'Playfair Display', serif;">
                Master Culinary <span class="text-gradient-brand">Excellence</span>
            </h2>
            <div class="section-divider mb-6"></div>
            <p class="text-gray-600 text-base lg:text-lg max-w-3xl mx-auto font-poppins leading-relaxed" style="font-family: 'Poppins', sans-serif;">
                Elevate your culinary skills with our comprehensive catering courses designed by industry professionals
            </p>
        </div>

        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 mb-12" id="courses-grid">
            @forelse($courses as $course)
            <!-- Course {{ $loop->iteration }} -->
            <div class="course-card bg-white ">
                <div class="course-image-container h-60">
                    {!! $course->getResponsiveImageHtml('course-image w-full h-full object-cover') !!}
                    
                    @if($course->has_certificate)
                        <div class="certificate-badge p-2 flex justify-center items-center" style="color: #ca8a04;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17 15.2454V22.1169C17 22.393 16.7761 22.617 16.5 22.617C16.4094 22.617 16.3205 22.5923 16.2428 22.5457L12 20L7.75725 22.5457C7.52046 22.6877 7.21333 22.6109 7.07125 22.3742C7.02463 22.2964 7 22.2075 7 22.1169V15.2454C5.17107 13.7793 4 11.5264 4 9C4 4.58172 7.58172 1 12 1C16.4183 1 20 4.58172 20 9C20 11.5264 18.8289 13.7793 17 15.2454ZM9 16.4185V19.4676L12 17.6676L15 19.4676V16.4185C14.0736 16.7935 13.0609 17 12 17C10.9391 17 9.92643 16.7935 9 16.4185ZM12 15C15.3137 15 18 12.3137 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 12.3137 8.68629 15 12 15Z"/>
                            </svg>
                        </div>
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 font-playfair">{{ $course->title }}</h3>
                    <p class="text-gray-600 mb-6 font-inter text-sm leading-relaxed">
                        {{ $course->short_description ?: Str::limit($course->description, 120) }}
                    </p>
                    <a href="{{ route('academy.course.details', $course->slug) }}" 
                       class="btn-primary bg-gradient-brand text-white px-6 py-3 font-medium font-poppins uppercase tracking-wide w-full hover:bg-gradient-brand-reverse inline-block text-center">
                        View Details
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No courses available at the moment.</p>
            </div>
            @endforelse
        </div>

        <!-- See More Button -->
        @if($courses->count() > 8)
        <div class="text-center">
            <button class="rounded-md bg-none border-2 border-brand-purple text-brand-purple px-4 py-4 font-semibold font-poppins uppercase tracking-wide transition-all duration-300 hover:bg-brand-purple hover:text-white">
                <span class="inline-flex items-center">
                    See More Courses
                    <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"/>
                    </svg>
                </span>
            </button>
        </div>
        @endif
    </div>
</section>
    

@endsection