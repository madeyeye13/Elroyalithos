@extends('layouts.app')

@section('title', 'El Royalithos | Culinary School in Lagos & Online Courses')
@section('content')

    <style>
        .bg-gradient-brand { background: linear-gradient(to right, #a22a72,
    </style>

    <section class="hero-section" id="heroSection">
        <!-- Progress bar -->
        <div class="progress-bar" id="progressBar"></div>
        
        <!-- Video Slide -->

        <div class="hero-video active" id="videoSlide">
            <video 
                id="heroVideo" 
                muted 
                autoplay 
                playsinline 
                loop 
                preload="auto" 
                poster="/image/Elroyalithos-thumbnail-optimized.webp"
                fetchpriority="high"
            >
                <source src="/image/ElRoyalithos-catering-institute-classrooms-v2.webm" type="video/webm">
                Your browser does not support the video tag.
            </video>

            <div class="hero-overlay"></div>

            <div class="hero-content">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h1 class="text-4xl md:text-5xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                        Premier Culinary School in Lagos & Online
                    </h1>
                    <p class="text-base md:text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                        Join El Royalithos to learn from expert chefs, take online cooking classes, and earn your culinary certificate in Nigeria or from anywhere in the world.
                    </p>
                    
                    <a href="{{ route('academy') }}"  aria-label="apply now"></a><button class="bg-gradient-brand text-white px-4 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm shadow-lg">
                        Apply Now
                    </button></a>
                </div>
            </div>
            
            

            <!-- Schema markup for SEO -->
            <script type="application/ld+json">
                {
                "@context": "https://schema.org",
                "@type": "VideoObject",
                "name": "Welcome to EL Royalithos",
                "description": "Discover the world of professional cooking and embark on your culinary journey with EL Royalithos.",
                "thumbnailUrl": "https://elroyalithos.com/image/Elroyalithos-thumbnail-optimized.webp",
                "uploadDate": "2025-07-08T12:00:00+00:00",
                "contentUrl": "https://elroyalithos.com/image/ElRoyalithos-catering-institute-classrooms.webm",
                "embedUrl": "https://elroyalithos.com",
                "duration": "PT0M30S",
                "regionsAllowed": "NG",
                "interactionStatistic": {
                    "@type": "InteractionCounter",
                    "interactionType": { "@type": "WatchAction" },
                    "userInteractionCount": 1245
                },
                "publication": [
                    {
                    "@type": "BroadcastEvent",
                    "isLiveBroadcast": false,
                    "startDate": "2025-07-08T12:00:00+00:00",
                    "endDate": "2025-07-08T12:00:30+00:00"
                    }
                ]
                }
            </script>
        </div>
        
        
        <!-- Slide 1 -->
        <div class="hero-slide" style="background-image: url('image/2.webp')">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl md:text-5xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                        The Best Culinary School <br>
                        <span class="text-gradient-brand">In Nigeria</span>
                    </h2>
                    <p class="text-base md:text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                        Learn to cook like a pro with top-notch facilities and friendly experts who’ll guide you to culinary excellence.
                    </p>
                    <a href="{{ route('academy') }}" aria-label="apply now"></a><button class="bg-gradient-brand text-white px-8 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm shadow-lg">
                        Apply Now
                    </button></a>
                </div>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="hero-slide" style="background-image: url('image/30.webp')">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl md:text-5xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                        The No 1 Culinary School <br>
                        <!--<span class="text-gradient-brand">In Lagos</span>-->
                    </h2>
                    <p class="text-base md:text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                        Explore chef programs, culinary classes, and online courses from our campus or anywhere in Nigeria.
                    </p>
                    <a href="{{ route('academy') }}"  aria-label="apply now"></a><button class="bg-gradient-brand text-white px-8 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm shadow-lg">
                        Apply Now
                    </button></a>
                </div>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="hero-slide" style="background-image: url('image/41.webp')">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <h2 class="text-4xl md:text-5xl lg:text-7xl font-bold mb-6" style="font-family: 'Playfair Display', serif;">
                        Elite <br>
                        <span class="text-gradient-brand">Chef Instructors</span>
                    </h2>
                    <p class="text-base md:text-lg lg:text-xl mb-8 text-gray-200 max-w-2xl mx-auto" style="font-family: 'Poppins', sans-serif;">
                        Get mentored by top chefs and earn your culinary certificate through our expert-led in-person and online classes.
                    </p>
                    <a href="{{ route('academy') }}"  aria-label="apply now"></a><button class="bg-gradient-brand text-white px-8 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm shadow-lg">
                        Apply Now
                    </button></a>
                </div>
            </div>
        </div>
        
        <!-- Navigation arrows -->
        <button class="hero-nav prev" id="prevBtn" aria-label="Previous slide">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M7.82843 10.9999H20V12.9999H7.82843L13.1924 18.3638L11.7782 19.778L4 11.9999L11.7782 4.22168L13.1924 5.63589L7.82843 10.9999Z"></path></svg>
        </button>
        <button class="hero-nav next" id="nextBtn" aria-label="Next slide">
            <svg xmlns="http://www.w3.org/2000/svg" class= "w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"></path></svg>
        </button>
        
        <!-- Slide indicators -->
        <div class="slide-indicators" id="indicators">
            <div class="indicator video active" data-slide="0"></div>
            <div class="indicator" data-slide="1"></div>
            <div class="indicator" data-slide="2"></div>
            <div class="indicator" data-slide="3"></div>
        </div>
    </section>



    <!-- Features Section -->
    <section class="features-section bg-gray-50 py-8 md:py-12 border-y border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- ✅ Screen reader friendly section heading -->
            <h2 class="sr-only">Key Features of El Royalithos Culinary School</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 text-center">
                
                <!-- Expert Instructors -->
                <div class="feature-item p-4 md:p-6">
                    <div class="feature-icon mb-3 md:mb-4 mb-3 md:mb-4 flex justify-center items-center"">
                        <div class="feature-icon mb-3 md:mb-4 flex justify-center items-center" style="color: #a22a72;">
                              <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 14V16C8.68629 16 6 18.6863 6 22H4C4 17.5817 7.58172 14 12 14ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11ZM18 21.5L15.0611 23.0451L15.6224 19.7725L13.2447 17.4549L16.5305 16.9775L18 14L19.4695 16.9775L22.7553 17.4549L20.3776 19.7725L20.9389 23.0451L18 21.5Z"/>
                              </svg>
                        </div>

                    </div>
                    <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
                        Expert Instructors
                    </h3>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Learn from certified chefs with 10+ years experience
                    </p>
                </div>
                
                <!-- Hands-On Training -->
                <div class="feature-item p-4 md:p-6">
                    <div class="feature-icon mb-3 md:mb-4 flex justify-center items-center" style="color: #a22a72;">
                        <svg xmlns="http://www.w3.org/2000/svg" class= "w-6 h-6" viewBox="0 0 24 24" fill="currentColor"><path d="M5.32943 3.27158C6.56252 2.8332 7.9923 3.10749 8.97927 4.09446C10.1002 5.21537 10.3019 6.90741 9.5843 8.23385L20.293 18.9437L18.8788 20.3579L8.16982 9.64875C6.84325 10.3669 5.15069 10.1654 4.02952 9.04421C3.04227 8.05696 2.7681 6.62665 3.20701 5.39332L5.44373 7.63C6.02952 8.21578 6.97927 8.21578 7.56505 7.63C8.15084 7.04421 8.15084 6.09446 7.56505 5.50868L5.32943 3.27158ZM15.6968 5.15512L18.8788 3.38736L20.293 4.80157L18.5252 7.98355L16.7574 8.3371L14.6361 10.4584L13.2219 9.04421L15.3432 6.92289L15.6968 5.15512ZM8.97927 13.2868L10.3935 14.7011L5.09018 20.0044C4.69966 20.3949 4.06649 20.3949 3.67597 20.0044C3.31334 19.6417 3.28744 19.0699 3.59826 18.6774L3.67597 18.5902L8.97927 13.2868Z"></path></svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
                        Hands-On Training
                    </h3>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Modern kitchen facilities with professional equipment
                    </p>
                </div>
                
                <!-- Job Placement -->
                <div class="feature-item p-4 md:p-6">
                    <div class="feature-icon mb-3 md:mb-4 flex justify-center items-center" style="color: #a22a72;">
                        <svg xmlns="http://www.w3.org/2000/svg" class= w-6 h-6 viewBox="0 0 24 24" fill="currentColor"><path d="M7 5V2C7 1.44772 7.44772 1 8 1H16C16.5523 1 17 1.44772 17 2V5H21C21.5523 5 22 5.44772 22 6V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V6C2 5.44772 2.44772 5 3 5H7ZM4 16V19H20V16H4ZM4 14H20V7H4V14ZM9 3V5H15V3H9ZM11 11H13V13H11V11Z"></path></svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
                        Job Placement
                    </h3>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Our exceptional culinary students get job offers
                    </p>
                </div>
                
                <!-- Certification -->
                <div class="feature-item p-4 md:p-6">
                    <div class="feature-icon mb-3 md:mb-4 flex justify-center items-center" style="color: #a22a72;">
                        <svg xmlns="http://www.w3.org/2000/svg" class= w-6 h-6 viewBox="0 0 24 24" fill="currentColor"><path d="M17 15.2454V22.1169C17 22.393 16.7761 22.617 16.5 22.617C16.4094 22.617 16.3205 22.5923 16.2428 22.5457L12 20L7.75725 22.5457C7.52046 22.6877 7.21333 22.6109 7.07125 22.3742C7.02463 22.2964 7 22.2075 7 22.1169V15.2454C5.17107 13.7793 4 11.5264 4 9C4 4.58172 7.58172 1 12 1C16.4183 1 20 4.58172 20 9C20 11.5264 18.8289 13.7793 17 15.2454ZM9 16.4185V19.4676L12 17.6676L15 19.4676V16.4185C14.0736 16.7935 13.0609 17 12 17C10.9391 17 9.92643 16.7935 9 16.4185ZM12 15C15.3137 15 18 12.3137 18 9C18 5.68629 15.3137 3 12 3C8.68629 3 6 5.68629 6 9C6 12.3137 8.68629 15 12 15Z"></path></svg>
                    </div>
                    <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-2" style="font-family: 'Poppins', sans-serif;">
                        Certification
                    </h3>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Internationally recognized culinary certificates
                    </p>
                </div>
                
            </div>
        </div>
    </section>


    

    <section id="home-about">
    <!-- ✅ Hidden semantic heading for accessibility & SEO -->
    <h2 class="sr-only">About El Royalithos Catering Institute</h2>

    <div class="abt-cont">
        <div class="abt-content">
            <!-- Section label -->
            <div class="small text-gradient-brand">ABOUT US</div>

            <!-- Visible headline -->
            <h3 class="text-2xl md:text-3xl lg:text-4xl font-playfair font-medium text-gray-900 mb-4">
                Where Passion Meets Culinary Excellence
            </h3>

            <!-- Description -->
            <p class="text-gray-600 leading-relaxed mb-6">
                At EL Royalithos Catering Institute, we believe that culinary art and cake making transcend mere cooking and baking. They're intricate blends of technique, planning, preparation, presentation, and styling – art forms fueled by passion. Every <a href="{{ route('academy') }}"  style="text-decoration:underline">course</a> is carefully crafted to refine your skills in culinary arts and cake making, spark creativity, and elevate your potential. With <a href="{{ route('about') }}"  style="text-decoration:underline">seasoned instructors,</a> hands-on training, and a focus on real-world application, we equip you for a successful <a href="{{ route('lagos') }}" style="text-decoration:none" >career</a>. Whether you're launching your journey or refining your expertise in cooking, baking, or cake decorating, this is where your culinary path begins, and excellence becomes instinctive.
            </p>

            <!-- Call to action -->
            <a href="{{ route('about') }}" 
                <button class="bg-gradient-brand text-white px-12 py-4 rounded-lg hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-base shadow-lg">
                    Learn More
                </button>
            </a>
        </div>

        <!-- Image -->
        <div class="abt-image">
          <img
            src="{{ asset('image/28-optimized.webp') }}"
            width="362"
            height="344"
            alt="Culinary Training at El Royalithos"
            loading="lazy"
            decoding="async"
          />
        </div>
    </div>
</section>



    <!-- HOMEPAGE Catering Courses Section -->
    @if(isset($featuredCourses) && $featuredCourses->count() > 0)
    <section id="courses-section" class="bg-gray-50 py-16 md:py-20 lg:py-24 bg-white relative overflow-hidden">
    <!-- Background Pattern -->
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Section Header -->
        <div class="text-center mb-12 lg:mb-16 animate-slide-up" id="header">
            <div class="mb-4">
                <span class="inline-block px-6 py-2 bg-gradient-brand text-white text-sm font-semibold uppercase tracking-widest font-inter">
                    FEATURED COURSES
                </span>
            </div>
            <h2 class="text-2xl md:text-3xl lg:text-4xl font-medium text-gray-900 mb-4 font-playfair" style="font-family: 'Playfair Display', serif;">
                Master Culinary <span class="text-gradient-brand">Excellence</span>
            </h2>
            <div class="section-divider mb-6"></div>
            <p class="text-gray-600 text-base lg:text-lg max-w-3xl mx-auto font-poppins leading-relaxed" style="font-family: 'Poppins', sans-serif;">
                Explore hands-on cooking classes, <a href="/e-learning" style="text-decoration:underline">online chef programs,</a> and professional baking courses designed to equip you with real-world culinary skills and certification.
            </p>
        </div>

        <!-- Courses Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8 mb-12" id="courses-grid">
            @forelse($featuredCourses as $course)
            <!-- Course {{ $loop->iteration }} -->
            <div class="course-card bg-white animate-slide-up staggered" style="--delay: {{ 0.1 * $loop->iteration }}s">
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
                        Learn More
                    </a>
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No featured courses available at the moment.</p>
            </div>
            @endforelse
        </div>

        <!-- See More Button -->
        <div class="text-center animate-slide-up staggered" style="--delay: 0.5s" id="see-more-btn">
            <a href="{{ route('academy') }}" 
               class="rounded-md bg-none border-2 border-brand-purple text-brand-purple px-4 py-4 font-semibold font-poppins uppercase tracking-wide transition-all duration-300 hover:bg-brand-purple hover:text-white inline-block">
                <span class="inline-flex items-center">
                    See More Courses
                    <svg xmlns="http://www.w3.org/2000/svg" class="ml-2 w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"/>
                    </svg>
                </span>

            </a>
        </div>
    </div>
</section>
@endif



<!------------------------GALLERY SECTION--------------------------->

    <section class="py-16 px-4">
        <div class="max-w-7xl mx-auto">
            <!-- Section Header -->
            <div class="text-center mb-12">
                <h2 class="text-2xl font-bold font-playfair text-gradient-brand mb-4">
                    Students in Training
                </h2>
                <p class="text-gray-600 font-inter text-lg max-w-2xl mx-auto">
                    Discover our passionate students as they embark on their journey of learning and growth
                </p>
            </div>

            <!-- Mobile View - Swipeable Gallery -->
            <div class="block min-[728px]:hidden">
                <div class="swipe-container flex gap-4 pb-4">
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img 
                            src="/image/44-optimized.webp" 
                            width="471" 
                            height="256" 
                            alt="Student Training 1" 
                            loading="lazy" 
                            class="gallery-image w-full h-64 object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                        <img 
                            src="/image/45-optimized (1).webp" 
                            width="455" 
                            height="256" 
                            alt="Student Training 2" 
                            loading="lazy" 
                            class="gallery-image w-full h-64 object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>

                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img 
                            src="/image/46-optimized.webp" 
                            width="455" 
                            height="256" 
                            alt="Student Training 2" 
                            loading="lazy" 
                            class="gallery-image w-full h-64 object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img 
                            src="/image/47-optimized.webp" 
                            width="455" 
                            height="256" 
                            alt="Student Training 2" 
                            loading="lazy" 
                            class="gallery-image w-full h-64 object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img 
                                src="/image/62-optimized.webp" 
                                width="455" 
                                height="256" 
                                alt="Student Training 5" 
                                loading="lazy"
                                class="gallery-image w-full h-64 object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>

                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img 
                                src="/image/49-optimized.webp" 
                                width="417" 
                                height="256" 
                                alt="Student Training 6" 
                                loading="lazy"
                                class="gallery-image w-full h-64 object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img 
                                src="/image/52-optimized.webp" 
                                width="411" 
                                height="256" 
                                alt="Student Training 7" 
                                loading="lazy"
                                class="gallery-image w-full h-64 object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img 
                                src="/image/52-optimized.webp" 
                                width="384" 
                                height="256" 
                                alt="Student Training 8" 
                                loading="lazy"
                                class="gallery-image w-full h-64 object-cover"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img src="/image/66.jpg" loading="lazy" alt="Student Training 9" class="gallery-image w-full h-64 object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    </div>
                    <div class="swipe-item w-72 flex-shrink-0">
                        <div class="relative overflow-hidden">
                            <img src="/image/53.jpg" loading="lazy" alt="Student Training 10" class="gallery-image w-full h-64 object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tablet View - 2 Column Grid -->
            <div class="hidden min-[728px]:block min-[1024px]:hidden">
                <div class="grid grid-cols-2 gap-6">
                    <div class="relative overflow-hidden">
                        <img src="/image/44.webp" loading="lazy" alt="Student Training 1" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/45.webp" alt="Student Training 2" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/46.webp" alt="Student Training 3" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/47.webp" alt="Student Training 4" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/62.webp" alt="Student Training 5" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/49.webp" alt="Student Training 6" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/50.webp" alt="Student Training 7" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/66.jpg" alt="Student Training 8" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/52.webp" alt="Student Training 9" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/53.jpg" alt="Student Training 10" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
            </div>

            <!-- Desktop View - 5 Column Grid -->
            <div class="hidden min-[1024px]:block">
                <div class="grid grid-cols-5 gap-6">
                    <div class="relative overflow-hidden">
                        <img src="/image/44.webp" alt="Student Training 1" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/45.webp" loading="lazy" alt="Student Training 2" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/46.webp" alt="Student Training 3" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/47.webp" alt="Student Training 4" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/62.webp" alt="Student Training 5" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/49.webp" alt="Student Training 6" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/50.webp" alt="Student Training 7" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/66.jpg"Learn More alt="Student Training 8" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/52.webp" alt="Student Training 9" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <img src="/image/53.jpg" alt="Student Training 10" class="gallery-image w-full h-64 object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
                    </div>
                </div>
            </div>

            <!-- Check Gallery Button -->
            <div class="text-center mt-12">
                <a href="{{ route('gallery') }}" ></a><button class="bg-gradient-brand hover:bg-gradient-brand-reverse text-white font-bold py-4 px-8 font-poppins text-lg transition-all duration-300">
                    CHECK GALLERY
                </button></a>
            </div>
        </div>
    </section>

    <!--------------WHY CHOOSE US----------------------->

    <section class="bg-white py-16 md:py-20 lg:py-24">
        <!-- Semantic heading for SEO & accessibility (hidden visually) -->
        <h2 class="sr-only">Why Choose Our Culinary School</h2>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
            <!-- Header -->
            <div class="text-center mb-12 md:mb-16 lg:mb-20">
                <h3 class="font-inter font-semibold text-sm md:text-base lg:text-base tracking-wider uppercase mb-4 text-gradient-brand animate-fade-in">
                    WHY CHOOSE US
                </h3>
                <h3 class="font-playfair text-2xl md:text-3xl lg:text-4xl xl:text-4xl font-medium text-gray-900 mb-6 animate-fade-in">
                    The Difference Is Clear
                </h3>
                <p class="font-poppins text-gray-600 text-base md:text-lg lg:text-xl max-w-3xl mx-auto leading-relaxed animate-fade-in">
                    Discover what sets El Royalithos apart — expert chef instructors, hands-on culinary training, and career-focused programs that prepare you for real opportunities in food and hospitality.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6 md:gap-8 lg:gap-10">
                
                <!-- Feature 1 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation" style="--delay: 1;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14 text-gradient-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad1)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        Flexible Training Programs
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Customized <a href="https://elroyalithos.com/academy/cake-making-and-sugarcraft" style="text-decoration: underline;">chef and baking courses</a> that adapt to your schedule, whether you're starting fresh or upgrading your skills.

                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation" style="--delay: 2;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad2" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad2)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        Continental Cuisine
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Master international culinary techniques from around the world.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation" style="--delay: 3;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad3" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad3)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        Global & Local Cookery Art
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Blend traditional Nigerian flavors with global cuisine to build a truly versatile cooking portfolio.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation" style="--delay: 4;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad4" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad4)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        African Cuisine
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Explore the rich, diverse world of African dishes and heritage through immersive culinary practice.
                    </p>
                </div>

                <!-- Feature 5 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation" style="--delay: 5;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad5" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad5)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0A2.717 2.717 0 003 15.546V9.5A4.5 4.5 0 017.5 5H18a3 3 0 013 3v7.546z"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        Cake Making & Sugarcraft
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Learn to bake and decorate professional-grade cakes with fondant, buttercream, and sugarcraft artistry.
                    </p>
                </div>

                

                <!-- Feature 6 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation" style="--delay: 7;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad7" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad7)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        Patisserie
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Refine your pastry skills with advanced patisserie training — from puff pastry to plated desserts.
                    </p>
                </div>

                <!-- Feature 8 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation" style="--delay: 8;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad8" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad8)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        Top-Notch Classroom
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Train in modern, fully equipped culinary classrooms designed for safe, effective hands-on learning.
                    </p>
                </div>

                <!-- Feature 9 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation" style="--delay: 9;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad9" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad9)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        Free Consultation
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Get personalized guidance to choose the right culinary course for your goals — we’re here to help you succeed.
                    </p>
                </div>

                <!-- Feature 10 -->
                <div class="feature-item bg-white border border-gray-100 p-6 md:p-8 hover:border-gray-200 animate-fade-in stagger-animation md:col-span-1 lg:col-span-3 lg:mx-auto lg:max-w-md" style="--delay: 10;">
                    <div class="icon-container mb-6">
                        <svg class="w-12 h-12 md:w-14 md:h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <defs>
                                <linearGradient id="grad10" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" style="stop-color:#a22a72;stop-opacity:1" />
                                    <stop offset="100%" style="stop-color:#e31f21;stop-opacity:1" />
                                </linearGradient>
                            </defs>
                            <path stroke="url(#grad10)" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11m0-5.5a1.5 1.5 0 013 0v3m0 0V11"/>
                        </svg>
                    </div>
                    <h3 class="font-inter font-medium text-lg md:text-xl text-gray-900 mb-3">
                        100% Hands-On Training
                    </h3>
                    <p class="font-poppins text-gray-600 text-sm md:text-sm leading-relaxed">
                        Experience real chef training with practical, kitchen-based learning in every class, every day.
                    </p>
                </div>

            </div>
        </div>
    </section>


    <!------------------------REPUTATION------------------>

    <section class="reputation-bg py-16 md:py-20 lg:py-24 relative overflow-hidden">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl relative z-10">
            <!-- Section Title -->
            <div class="text-center mb-12 md:mb-16 lg:mb-20">
                <h2 class="section-title font-playfair text-2xl md:text-3xl lg:text-4xl xl:text-5xl font-medium text-white mb-4">
                    Our Reputation
                </h2>
                <div class="section-title w-20 h-1 bg-gradient-brand mx-auto"></div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 md:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-12 lg:gap-16">
                
                <!-- Graduands -->
                <div class="counter-item text-center">
                    <div class="mb-4">
                        <span class="counter-number text-3xl md:text-4xl lg:text-5xl xl:text-5xl text-white font-inter" data-count="1000+">0</span>
                    </div>
                    <h3 class="font-poppins text-lg md:text-xl lg:text-2xl font-semibold text-gray-200 tracking-wide">
                        Graduates
                    </h3>
                    <div class="w-12 h-0.5 bg-gradient-brand mx-auto mt-3"></div>
                </div>
                
                
                <!-- Founded Year -->
                <div class="counter-item text-center">
                    <div class="mb-4">
                        <span class="counter-number text-3xl md:text-4xl lg:text-5xl xl:text-5xl text-white font-inter" data-count="2002">0</span>
                    </div>
                    <h3 class="font-poppins text-lg md:text-xl lg:text-2xl font-semibold text-gray-200 tracking-wide">
                        Year Founded
                    </h3>
                    <div class="w-12 h-0.5 bg-gradient-brand mx-auto mt-3"></div>
                </div>

                

                <!-- Courses -->
                <div class="counter-item text-center">
                    <div class="mb-4">
                        <span class="counter-number text-3xl md:text-4xl lg:text-5xl xl:text-5xl text-white font-inter" data-count="2">0</span>
                    </div>
                    <h3 class="font-poppins text-lg md:text-xl lg:text-2xl font-semibold text-gray-200 tracking-wide">
                        Department
                    </h3>
                    <div class="w-12 h-0.5 bg-gradient-brand mx-auto mt-3"></div>
                </div>

                <!-- Instructors -->
                <div class="counter-item text-center">
                    <div class="mb-4">
                        <span class="counter-number text-3xl md:text-4xl lg:text-5xl xl:text-5xl text-white font-inter" data-count="8">0</span>
                    </div>
                    <h3 class="font-poppins text-lg md:text-xl lg:text-2xl font-semibold text-gray-200 tracking-wide">
                        Instructors
                    </h3>
                    <div class="w-12 h-0.5 bg-gradient-brand mx-auto mt-3"></div>
                </div>

            </div>
        </div>
        
        <!-- Decorative Elements -->
        <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute top-10 left-10 w-2 h-2 bg-white opacity-20 animate-pulse"></div>
            <div class="absolute top-20 right-20 w-3 h-3 bg-gradient-brand opacity-30 animate-pulse" style="animation-delay: 1s;"></div>
            <div class="absolute bottom-20 left-20 w-2 h-2 bg-white opacity-20 animate-pulse" style="animation-delay: 2s;"></div>
            <div class="absolute bottom-10 right-10 w-3 h-3 bg-gradient-brand opacity-30 animate-pulse" style="animation-delay: 3s;"></div>
        </div>
    </section>


    <!--------------------------------TESTIMONIA------------------------------------->

    <section id="testimonial" class="bg-white">
        <div class="container mx-auto flex flex-col md:flex-row overflow-hidden" x-data="{ testimonialActive: 2 }" x-cloak>
            <div class="relative w-full py-2 md:py-24 bg-black md:w-1/2 flex flex-col item-center justify-center">
                
                <div class="absolute top-0 left-0 z-10 grid-indigo w-16 h-16 md:w-40 md:h-40 md:ml-20 md:mt-24"></div>
                
                <div class="relative text-2xl md:text-5xl py-2 px-6 md:py-6 md:px-1 md:w-64 md:mx-auto text-white font-semibold leading-tight tracking-tight mb-0 z-20 font-playfair">
                    <span class="md:block">What Our</span>
                    <span class="md-block">Past Students & Graduates</span>
                    <span class="block">Are Saying!</span>
                </div>

                <div class="absolute right-0 bottom-0 mr-4 mb-4 hidden md:block">
                    <button 
                        class="rounded-l-full border-r bg-white text-gray-500 focus:outline-none hover:text-brand-purple font-bold w-12 h-10 transition-colors duration-300"
                        x-on:click="testimonialActive = testimonialActive === 1 ? 5 : testimonialActive - 1">
                        &#8592;
                    </button><button 
                        class="rounded-r-full bg-white text-gray-500 focus:outline-none hover:text-brand-purple font-bold w-12 h-10 transition-colors duration-300"
                        x-on:click="testimonialActive = testimonialActive >= 5 ? 1 : testimonialActive + 1">
                        &#8594;
                      </button>
                </div>
            </div>

            <div class="bg-white md:w-1/2">
                <div class="flex flex-col h-full relative">

                    <div class="absolute top-0 left-0 mt-3 ml-4 md:mt-5 md:ml-12">
                        <svg xmlns="http://www.w3.org/2000/svg" class="text-red-200 fill-current w-12 h-12 md:w-16 md:h-16" viewBox="0 0 24 24"><path d="M6.5 10c-.223 0-.437.034-.65.065.069-.232.14-.468.254-.68.114-.308.292-.575.469-.844.148-.291.409-.488.601-.737.201-.242.475-.403.692-.604.213-.21.492-.315.714-.463.232-.133.434-.28.65-.35.208-.086.39-.16.539-.222.302-.125.474-.197.474-.197L9.758 4.03c0 0-.218.052-.597.144C8.97 4.222 8.737 4.278 8.472 4.345c-.271.05-.56.187-.882.312C7.272 4.799 6.904 4.895 6.562 5.123c-.344.218-.741.4-1.091.692C5.132 6.116 4.723 6.377 4.421 6.76c-.33.358-.656.734-.909 1.162C3.219 8.33 3.02 8.778 2.81 9.221c-.19.443-.343.896-.468 1.336-.237.882-.343 1.72-.384 2.437-.034.718-.014 1.315.028 1.747.015.204.043.402.063.539.017.109.025.168.025.168l.026-.006C2.535 17.474 4.338 19 6.5 19c2.485 0 4.5-2.015 4.5-4.5S8.985 10 6.5 10zM17.5 10c-.223 0-.437.034-.65.065.069-.232.14-.468.254-.68.114-.308.292-.575.469-.844.148-.291.409-.488.601-.737.201-.242.475-.403.692-.604.213-.21.492-.315.714-.463.232-.133.434-.28.65-.35.208-.086.39-.16.539-.222.302-.125.474-.197.474-.197L20.758 4.03c0 0-.218.052-.597.144-.191.048-.424.104-.689.171-.271.05-.56.187-.882.312-.317.143-.686.238-1.028.467-.344.218-.741.4-1.091.692-.339.301-.748.562-1.05.944-.33.358-.656.734-.909 1.162C14.219 8.33 14.02 8.778 13.81 9.221c-.19.443-.343.896-.468 1.336-.237.882-.343 1.72-.384 2.437-.034.718-.014 1.315.028 1.747.015.204.043.402.063.539.017.109.025.168.025.168l.026-.006C13.535 17.474 15.338 19 17.5 19c2.485 0 4.5-2.015 4.5-4.5S19.985 10 17.5 10z"/></svg>
                    </div>
                     
                    <div class="h-full relative z-10">
                        <div x-show.immediate="testimonialActive === 1">
                            <p class="text-gray-600 font-inter font-normal italic px-6 py-6 md:px-16 md:py-10 text-base md:text-xl" x-show.transition="testimonialActive == 1">
                                The Professional Culinary Arts program transformed my passion for cooking into a rewarding career. The hands-on training and expert guidance helped me master fundamental techniques and develop my own culinary style. I now run my own successful catering business!
                            </p>
                        </div>
                        
                        <div x-show.immediate="testimonialActive === 2">
                            <p class="text-gray-600 font-inter font-normal italic px-6 py-6 md:px-16 md:py-10 text-base md:text-xl" x-show.transition="testimonialActive == 2">
                                The Pastry and Baking Mastery course exceeded all my expectations. The instructors were incredibly knowledgeable, and the practical sessions gave me the confidence to create beautiful desserts. I've since opened my own bakery and couldn't be happier!
                            </p>
                        </div>
                        
                        <div x-show.immediate="testimonialActive === 3"> 
                            <p class="text-gray-600 font-inter font-normal italic px-6 py-6 md:px-16 md:py-10 text-base md:text-xl" x-show.transition="testimonialActive == 3">
                                The Event Catering Management program gave me the skills to handle large-scale events with confidence. From menu planning to execution, I learned everything needed to deliver exceptional catering services. My business has grown tremendously since graduation!
                            </p>
                        </div>

                        <div x-show.immediate="testimonialActive === 4"> 
                            <p class="text-gray-600 font-inter font-normal italic px-6 py-6 md:px-16 md:py-10 text-base md:text-xl" x-show.transition="testimonialActive == 4">
                                The International Cuisine Specialization opened my eyes to flavors from around the world. The cultural immersion and authentic cooking techniques I learned have made me a more versatile chef. My clients love the diverse menu options I can now offer!
                            </p>
                        </div>

                        <div x-show.immediate="testimonialActive === 5"> 
                            <p class="text-gray-600 font-inter font-normal italic px-6 py-6 md:px-16 md:py-10 text-base md:text-xl" x-show.transition="testimonialActive == 5">
                                The Food Safety and Kitchen Management course was exactly what I needed to elevate my culinary career. The comprehensive training on hygiene standards and efficient kitchen operations has made me a more professional and reliable chef.
                            </p>
                        </div>
                    </div>

                    <div class="flex my-4 justify-center items-center">
                        <button 
                            @click.prevent="testimonialActive = 1" 
                            class="text-center font-bold focus:outline-none focus:shadow-outline inline-block rounded-full mx-2 transition-all duration-300"
                            :class="{'h-12 w-12 opacity-25 bg-red-300 text-gray-600': testimonialActive != 1, 'h-16 w-16 opacity-100 bg-gradient-brand text-white': testimonialActive == 1 }"	
                        >AM</button>
                        <button 
                            @click.prevent="testimonialActive = 2" 
                            class="text-center font-bold focus:outline-none focus:shadow-outline inline-block rounded-full mx-2 transition-all duration-300"
                            :class="{'h-12 w-12 opacity-25 bg-red-300 text-gray-600': testimonialActive != 2, 'h-16 w-16 opacity-100 bg-gradient-brand text-white': testimonialActive == 2 }"	
                        >SC</button>
                        <button 
                            @click.prevent="testimonialActive = 3" 
                            class="text-center font-bold focus:outline-none focus:shadow-outline inline-block rounded-full mx-2 transition-all duration-300"
                            :class="{'h-12 w-12 opacity-25 bg-red-300 text-gray-600': testimonialActive != 3, 'h-16 w-16 opacity-100 bg-gradient-brand text-white': testimonialActive == 3 }"
                        >KA</button>

                        <button 
                            @click.prevent="testimonialActive = 4" 
                            class="text-center font-bold focus:outline-none focus:shadow-outline inline-block rounded-full mx-2 transition-all duration-300"
                            :class="{'h-12 w-12 opacity-25 bg-red-300 text-gray-600': testimonialActive != 4, 'h-16 w-16 opacity-100 bg-gradient-brand text-white': testimonialActive == 4 }"
                        >DM</button>

                        <button 
                            @click.prevent="testimonialActive = 5" 
                            class="text-center font-bold focus:outline-none focus:shadow-outline inline-block rounded-full mx-2 transition-all duration-300"
                            :class="{'h-12 w-12 opacity-25 bg-red-300 text-gray-600': testimonialActive != 5, 'h-16 w-16 opacity-100 bg-gradient-brand text-white': testimonialActive == 5 }"
                        >EO</button>
                    </div>
                     
                    <div class="flex justify-center px-6 pt-2 pb-6 md:py-6">
                        <div class="text-center" x-show="testimonialActive == 1">
                            <h2 class="text-sm md:text-base font-bold text-gray-700 leading-tight font-poppins">Akosua Mensah</h2>
                            <small class="text-gray-500 text-xs md:text-sm truncate font-inter">Owner, Golden Spoon Catering</small>
                        </div>

                        <div class="text-center" x-show="testimonialActive == 2">
                            <h2 class="text-sm md:text-base font-bold text-gray-700 leading-tight font-poppins">Sarah Coleman</h2>
                            <small class="text-gray-500 text-xs md:text-sm truncate font-inter">Master Baker & Pastry Chef</small>
                        </div>

                        <div class="text-center" x-show="testimonialActive == 3">
                            <h2 class="text-sm md:text-base font-bold text-gray-700 leading-tight font-poppins">Kwame Asante</h2>
                            <small class="text-gray-500 text-xs md:text-sm truncate font-inter">Event Catering Director</small>
                        </div>

                        <div class="text-center" x-show="testimonialActive == 4">
                            <h2 class="text-sm md:text-base font-bold text-gray-700 leading-tight font-poppins">Fatima Mohammed</h2>
                            <small class="text-gray-500 text-xs md:text-sm truncate font-inter">Executive Chef, Fusion Cuisine</small>
                        </div>	

                        <div class="text-center" x-show="testimonialActive == 5">
                            <h2 class="text-sm md:text-base font-bold text-gray-700 leading-tight font-poppins">Emmanuel Osei</h2>
                            <small class="text-gray-500 text-xs md:text-sm truncate font-inter">Head Chef, Premier Hotels</small>
                        </div>	
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!----------------------------------BLOG AT HOME PAGE---------->

    @if($recentPosts && $recentPosts->count() > 0)
    <!-- HOME-BLOG SECTION -->
    <section id="home-blog" class="py-20 px-4 tab:px-8 lg:px-16 bg-gray-50">
        <h2 class="text-2xl font-medium text-gray-800 mb-12 text-center font-playfair">Latest from Our Culinary <a href="{{ route('blog.index') }}"  style="text-decoration:underline">Blog</a></h2>
        <p class="text-center text-gray-600 text-sm max-w-xl mx-auto mb-12">
        Explore tips, recipes, career advice, and insights from our expert chefs to help you grow in your culinary journey.
        </p>

        <!-- Blog Row: swipe on mobile, grid on larger -->
        <div class="flex overflow-x-auto space-x-4 snap-x snap-mandatory scrollbar-none
                    tab:grid tab:grid-cols-2 tab:gap-6
                    lg:grid-cols-4 lg:gap-8">
            
            @foreach($recentPosts as $post)
            <!-- CARD {{ $loop->iteration }} -->
            <article class="w-72 flex-shrink-0 snap-start tab:w-auto">
                <div class="space-y-2">
                    @if($post->featured_image)
                    <img src="{{ asset('storage/' . $post->featured_image) }}"
                        class="w-full h-56 object-cover" 
                        alt="{{ $post->title }}">
                    @else
                    <div class="w-full h-56 bg-gray-200 flex items-center justify-center">
                        <span class="text-gray-400 text-sm">No Image</span>
                    </div>
                    @endif
                    
                    <div class="text-xs text-gray-500">
                        {{ $post->author_name }} · 
                        {{ $post->published_at->format('d M Y') }} · 
                        <span class="text-brand-purple">{{ $post->category->name }}</span>
                    </div>
                    
                    <h3 class="text-lg font-semibold">
                        <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-brand-purple">
                            {{ Str::limit($post->title, 40) }}
                        </a>
                    </h3>
                    
                    <p class="text-sm text-gray-600">{{ Str::limit($post->excerpt, 80) }}</p>
                    
                    <a href="{{ route('blog.show', $post->slug) }}" 
                    class="text-sm font-medium hover:text-brand-purple">Read post →</a>
                </div>
            </article>
            @endforeach
        </div>

        <!-- See more -->
        <div class="mt-12 text-center">
            <a href="{{ route('blog.index') }}"
            class="inline-block px-8 py-4 bg-gradient-brand text-white font-medium
                    hover:bg-brand-purple/90 focus:outline-none focus:ring-2 focus:ring-brand-purple/50
                    transition-colors duration-200">
                See more
            </a>
        </div>
    </section>
    @endif
    
    
    <!-- Location & Contact Info -->

<section class="bg-white py-16">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid md:grid-cols-2 gap-12 items-start">
      <!-- Text Content -->
      <div>
        <a href="{{ route('lagos') }}" style="text-decoration:none"><h2 class="text-2xl font-playfair font-bold text-gradient-brand mb-4">
          EL Royalithos Culinary School | Lagos
        </h2></a>
        <p class="text-gray-700 mb-6">
          Our Lagos-based culinary academy offers hands-on training for aspiring chefs, bakers, and food lovers. Whether you're pursuing a chef certificate or part-time culinary classes, we welcome you to explore our professional programs.
        </p>

        <div class="space-y-5 text-gray-800 text-base">
          <div class="flex items-start gap-3">
            <!-- Map Pin Icon -->
            <svg class="w-6 h-6 text-red-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 11.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-7.5 8-13a8 8 0 10-16 0c0 5.5 8 13 8 13z"/>
            </svg>
            <p><strong>Address:</strong> 64, Ire-Akari Estate Road, Oludegun Bus Stop, Isolo, Lagos</p>
          </div>

          <div class="flex items-start gap-3">
            <!-- Phone Icon -->
            <svg class="w-6 h-6 text-red-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h1.6a1 1 0 01.98.804l.42 2.52a1 1 0 01-.272.916l-1.2 1.2a16 16 0 006.32 6.32l1.2-1.2a1 1 0 01.916-.272l2.52.42a1 1 0 01.804.98V19a2 2 0 01-2 2h-.5C8.253 21 3 15.747 3 9.5V9a2 2 0 012-2z"/>
            </svg>
            <p>
              <strong>Phone:</strong><br>
              0802 334 3712<br>
              0802 716 8885
            </p>
          </div>

          <div class="flex items-start gap-3">
            <!-- Email Icon -->
            <svg class="w-6 h-6 text-red-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4h16v16H4z"/>
              <path stroke-linecap="round" stroke-linejoin="round" d="M4 4l8 8 8-8"/>
            </svg>
            <p><strong>Email:</strong> royalithos@gmail.com</p>
          </div>

          <div class="flex items-start gap-3">
            <!-- Clock Icon -->
            <svg class="w-6 h-6 text-red-700 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/>
              <circle cx="12" cy="12" r="9"/>
            </svg>
            <p>
              <strong>Hours:</strong><br>
              Mon – Thurs: 10am – 3pm<br>
              (Closing time may differ)<br>
              Saturdays (Part-time): 9am – 4pm<br>
              Sunday: Closed
            </p>
          </div>
        </div>
      </div>

      <!-- Google Map Embed -->
      <div class="w-full h-64 md:h-96 rounded-lg shadow-lg overflow-hidden">
        <iframe
          class="w-full h-full"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15855.735274821549!2d3.3039064915154888!3d6.530043123499863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8e5bfa3e219b%3A0xb5dad316207663cd!2sEL%20Royalithos%20Catering%20Institute!5e0!3m2!1sen!2sng!4v1750080954680!5m2!1sen!2sng"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
      </div>
    </div>
  </div>
</section>


    
    

@endsection