@extends('layouts.app')

@section('title', 'El Royalithos | About')
@section('content')



<style>
    

    /*-------------HERO IMAGE--------------*/

    .hero-bg {
            background-image: url('image/86.jpg');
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
                        <span class="text-white font-medium">About</span>
                    </li>
                </ol>
            </nav>

            <!-- Main Title -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-white mb-6 animate-fade-in-up">
                About
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed animate-fade-in-up max-w-2xl mx-auto">
                Defined by Purpose, Powered by Passion
            </p>

            <!-- Decorative Line -->
            <div class="flex items-center justify-center mb-8 animate-fade-in-up">
                <div class="h-px bg-white/30 w-16"></div>
                <div class="w-3 h-3 bg-gradient-brand rounded-full mx-4"></div>
                <div class="h-px bg-white/30 w-16"></div>
            </div>

           
        </div>

        
    </section>

<main class="font-inter">
    <!-- Who We Are Section -->
    <section class="py-16 px-4 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-gradient-brand mb-6">
                Who We Are - Premier Culinary School In Lagos
            </h1>
            <div class="w-24 h-1 bg-gradient-brand mx-auto mb-8"></div>
        </div>
        
        <div class="flex flex-col lg:flex-row gap-8 lg:gap-12 items-start">
            <div class="space-y-6 flex-1">
                <h2 class="text-2xl md:text-3xl font-playfair font-semibold text-gray-800">
                    EL Royalithos Catering Institute
                </h2>
                <p class="text-gray-600 leading-relaxed text-base">
                    Driven by a commitment to culinary excellence, <a href="{{ url('/') }}" style="text-decoration:none;">EL Royalithos Catering Institute</a> stands as Lagos's leading hub for <a href="{{ url('/academy') }}" style="text-decoration:none"">aspiring chefs, bakers, and culinary enthusiasts</a>. For more than twenty years, we have been instrumental in shaping Nigeria's culinary scene, turning aspirations into delectable outcomes.
                </p>
                <p class="text-gray-600 leading-relaxed text-base">
                    What sets us apart is our unique blend of practical, hands-on training in culinary arts and cake making, which integrates rich Nigerian and international culinary traditions. 
We believe exceptional cooking and baking arise from a deep understanding of ingredients, mastery of techniques, and a heartfelt approach to creation.
                </p>
                <p class="text-gray-600 leading-relaxed text-base">
                    Equipped with state-of-the-art kitchens and guided by seasoned instructors with experience in top-tier Nigerian and international restaurants and bakeries, we provide an atmosphere where creativity meets professionalism. In this environment, every student uncovers their culinary identity, hones their skills in cooking, baking, and cake making, discover their culinary voice and realizes their culinary dreams.
                </p>
            </div>
            <div class="flex-1">
                <img src="image/corimage2.jpg" 
                    alt="picture" 
                    class="w-full h-96 object-cover">
            </div>
        </div>
    </div>
</section>

    <!-- Mission & Goals Section -->
    <section class="py-16 px-4 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="grid md:grid-cols-2 gap-12 space-y-12 md:space-y-0">
                <!-- Mission -->
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-purple-500 to-blue-500 rounded-full mb-6">
                        <svg class="w-8 h-8 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-playfair font-semibold text-gray-800 mb-4">Our Mission</h3>
                    <p class="text-gray-600 leading-relaxed text-base">
                        To empower individuals with world-class culinary and cake making skills, fostering creativity, excellence, and innovation in the kitchen. We preserve the rich heritage of Nigerian and international cuisine while transforming dreams into sweet and savory realities. By providing hands-on training, nurturing talent, and promoting excellence, we strive to create culinary leaders and skilled cake artists who will elevate the food industry across Africa and beyond, bringing joy, beauty, and exceptional taste to every celebration.
                    </p>
                </div>
                <!-- Goals -->
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-purple-500 to-blue-500 rounded-full mb-6">
                        <svg class="w-8 h-8 text-brand-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-playfair font-semibold text-gray-800 mb-4">Our Goals</h3>
                    <div class="text-left">
                        <p class="text-gray-600 leading-relaxed text-base mb-6">
                            To be recognized as Africa's leading culinary and cake making institution, producing graduates who become successful entrepreneurs, professional chefs, pastry chefs, and culinary innovators. We aim to bridge the gap between traditional cooking, baking, and modern culinary arts.
                        </p>
                        
                        <!-- Goals List - Responsive Layout -->
                        <div class="space-y-6">
                            <!-- Goal 1 -->
                            <div class="border-l-4 border-purple-500 pl-4">
                                <h4 class="font-semibold text-gray-800 mb-2 text-sm min-[728px]:text-base">1. Culinary and Cake Making Excellence:</h4>
                                <ul class="text-gray-600 text-sm min-[728px]:text-base space-y-1">
                                    <li>• Equip students with comprehensive skills in cooking, baking, and cake making</li>
                                    <li>• Foster creativity, innovation, and attention to detail in food presentation and design</li>
                                    <li>• Encourage experimentation with new ingredients, techniques, and cuisines</li>
                                </ul>
                            </div>
                            
                            <!-- Goal 2 -->
                            <div class="border-l-4 border-purple-500 pl-4">
                                <h4 class="font-semibold text-gray-800 mb-2 text-sm min-[728px]:text-base">2. Culinary and Cake Design Expertise:</h4>
                                <ul class="text-gray-600 text-sm min-[728px]:text-base space-y-1">
                                    <li>• Provide specialized training in food service management, catering operations, and cake design</li>
                                    <li>• Develop students' skills in menu planning, logistics, client relations, event design, and cake decorating</li>
                                    <li>• Foster partnerships with industry professionals and organizations</li>
                                </ul>
                            </div>
                            
                            <!-- Goal 3 -->
                            <div class="border-l-4 border-purple-500 pl-4">
                                <h4 class="font-semibold text-gray-800 mb-2 text-sm min-[728px]:text-base">3. Industry Readiness and Career Success:</h4>
                                <ul class="text-gray-600 text-sm min-[728px]:text-base space-y-1">
                                    <li>• Offer industry-relevant curriculum and hands-on experience in culinary arts and cake making</li>
                                    <li>• Facilitate internships, mentorship, and industry connections</li>
                                    <li>• Prepare students for certifications, entrepreneurship, leadership roles, or further education</li>
                                </ul>
                            </div>
                            
                            <!-- Goal 4 -->
                            <div class="border-l-4 border-purple-500 pl-4">
                                <h4 class="font-semibold text-gray-800 mb-2 text-sm min-[728px]:text-base">4. Creativity, Innovation, and Continuous Improvement:</h4>
                                <ul class="text-gray-600 text-sm min-[728px]:text-base space-y-1">
                                    <li>• Encourage innovation and creativity in culinary arts, cake making, and catering</li>
                                    <li>• Foster a culture of continuous learning and improvement</li>
                                    <li>• Stay updated on industry trends, techniques, and technologies</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional responsive styles for larger screens -->
    <style>
        @media (min-width: 1024px) {
            .goals-grid-large {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
            }
        }
    </style>

    
    <!-- Training Options Section -->
    <section class="py-16 px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-gray-800 mb-4">
                    Training Options
                </h2>
                <p class="text-gray-600 text-base max-w-2xl mx-auto">
                    Choose the learning style that fits your lifestyle and career goals
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Physical Training -->
                <div class="bg-white p-8 border border-gray-200 hover:border-brand-purple transition-colors duration-300">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-brand rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-playfair font-semibold text-gray-800">Physical Training</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-base mb-6">
                        Immerse yourself in our fully equipped kitchen facilities with hands-on training from expert instructors. Experience real-time feedback, collaborative learning, and access to professional-grade equipment.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-brand-purple mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            State-of-the-art kitchen facilities
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-brand-purple mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Direct instructor guidance
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-brand-purple mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Networking opportunities
                        </li>
                    </ul>
                </div>

                <!-- Online Training -->
                <div class="bg-white p-8 border border-gray-200 hover:border-brand-purple transition-colors duration-300">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-brand rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-playfair font-semibold text-gray-800">Online Training</h3>
                    </div>
                    <p class="text-gray-600 leading-relaxed text-base mb-6">
                        Learn at your own pace with our comprehensive online courses. Perfect for busy professionals and those who prefer flexible scheduling while still receiving quality culinary education.
                    </p>
                    <ul class="space-y-2 text-gray-600">
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-brand-purple mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            Flexible learning schedule
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-brand-purple mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            HD video demonstrations
                        </li>
                        <li class="flex items-center">
                            <svg class="w-4 h-4 text-brand-purple mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                            </svg>
                            24/7 access to materials
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet The CEO Section -->
    <section class="py-16 px-4 lg:px-8 bg-gray-50">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-gray-800 mb-4">
                    Meet The CEO
                </h2>
                <div class="w-24 h-1 bg-gradient-brand mx-auto"></div>
            </div>

            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div class="relative">
                    <img src="image/TM13.webp" 
                         alt="Kemi Oluboro - CEO" 
                         class="w-full h-96 object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/50 to-transparent p-6">
                        <h3 class="text-xl font-playfair font-semibold text-white">Kemi Oluboro</h3>
                        <p class="text-gray-200">CEO & Founder</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <h3 class="text-2xl font-playfair font-semibold text-gray-800">
                        Culinary Excellence Personified
                    </h3>
                    <p class="text-gray-600 leading-relaxed text-base">
                        With over 25+ years of culinary expertise, Kemi Oluboro stands as a beacon of inspiration in Nigeria's culinary landscape. Her journey began in her grandmother's kitchen in Ibadan, where she first discovered her passion for transforming simple ingredients into extraordinary dishes. Driven by this passion, she pursued formal training and sought mentorship under seasoned chefs, honing her skills through intensive culinary programs and hands-on experience.
                    </p>
                    <p class="text-gray-600 leading-relaxed text-base">
                        Kemi's dedication to excellence earned her the prestigious Maggi Cooking Award, recognizing her innovative approach to Nigerian cuisine and her ability to blend traditional flavors with contemporary techniques. This achievement marked the beginning of her mission to elevate culinary education in Nigeria.
                    </p>
                    <p class="text-gray-600 leading-relaxed text-base">
                        Under her leadership, EL Royalithos has produced numerous success stories - students who have gone on to establish thriving restaurants, catering businesses, and food enterprises across West Africa. Her mentorship extends beyond technical skills, instilling entrepreneurial spirit and business acumen in every graduate.
                    </p>
                    <div class="flex items-center space-x-4 pt-4">
                        <div class="bg-gradient-brand text-white px-4 py-2 rounded-full text-sm font-medium">
                            Maggi Award Winner
                        </div>
                        <div class="bg-gradient-brand text-white px-4 py-2 rounded-full text-sm font-medium">
                            25+ Years Experience
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Meet The Chef Instructors Section -->
    <section class="py-16 px-4 lg:px-8">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-gray-800 mb-4">
                    Meet The Chef Instructors
                </h2>
                <p class="text-gray-600 text-base max-w-2xl mx-auto">
                    Our team of experienced culinary professionals brings diverse expertise and passion to every class
                </p>
            </div>
            <div id="instructors-container" class="instructor-grid"></div>
            
            <div class="text-center mt-12">
                <button id="toggle-instructors" class="bg-gradient-brand hover:bg-gradient-brand-reverse text-white px-8 py-3 font-medium transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-brand-purple focus:ring-offset-2">
                    See More Instructors
                </button>
            </div>
        </div>
    </section>

    <!-- Meet Other Staff Members Section -->
    <section class="py-16 px-4 lg:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-gray-800 mb-4">
                    Meet Other Staff Members
                </h2>
                <p class="text-gray-600 text-base max-w-2xl mx-auto">
                    Our dedicated support team ensures every aspect of your culinary journey is exceptional
                </p>
            </div>
            <div id="staff-container" class="staff-grid"></div>
        </div>
    </section>

    <!-- Enrollment Banner -->
    <section class="py-20 px-4 lg:px-8 bg-gradient-brand">
        <div class="max-w-4xl mx-auto text-center">
            <h2 class="text-3xl md:text-4xl font-playfair font-bold text-white mb-6">
                Ready to Take Your Culinary Dreams to Reality?
            </h2>
            <p class="text-xl text-white/90 mb-8 max-w-2xl mx-auto">
                Join thousands of successful graduates who transformed their passion for cooking into thriving careers
            </p>
            <a href="/academy"><button class="bg-white text-brand-purple px-10 py-4 rounded-full text-lg font-semibold hover:bg-gray-100 transition-colors duration-300 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-brand-purple">
                Enrol Now
            </button></a>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-16 px-4 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-playfair font-bold text-gray-800 mb-4">
                    Frequently Asked Questions
                </h2>
                <p class="text-gray-600 text-base">
                    Get answers to the most common questions about our programs
                </p>
            </div>

            <div class="space-y-4">
                <!-- FAQ Items -->
                <div class="faq-item bg-white border border-gray-200">
                    <button class="faq-trigger w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 focus:outline-none">
                        <span class="font-medium text-gray-800">What are the admission requirements?</span>
                        <svg class="faq-icon w-5 h-5 text-brand-purple transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content px-6 pb-0">
                        <div class="pb-4 text-gray-600">
                            Our programs are open to anyone with a passion for cooking. No prior culinary experience is required for our foundation courses. However, you must be at least 16 years old and have completed basic education.
                        </div>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-200">
                    <button class="faq-trigger w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 focus:outline-none">
                        <span class="font-medium text-gray-800">How long are the courses?</span>
                        <svg class="faq-icon w-5 h-5 text-brand-purple transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content px-6 pb-0">
                        <div class="pb-4 text-gray-600">
                            Course duration varies depending on the program. Our certificate programs range from 10 weeks - 22 weeks, Online courses offer flexible pacing and can be completed at your own speed.
                        </div>
                    </div>
                </div>

            

                <div class="faq-item bg-white border border-gray-200">
                    <button class="faq-trigger w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 focus:outline-none">
                        <span class="font-medium text-gray-800">What equipment do I need for online courses?</span>
                        <svg class="faq-icon w-5 h-5 text-brand-purple transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content px-6 pb-0">
                        <div class="pb-4 text-gray-600">
                            For online courses, you'll need basic kitchen equipment including knives, cutting boards, pots, and pans. We provide a detailed equipment list upon enrollment and offer equipment packages at discounted rates for students.
                        </div>
                    </div>
                </div>

                <div class="faq-item bg-white border border-gray-200">
                    <button class="faq-trigger w-full px-6 py-4 text-left flex justify-between items-center hover:bg-gray-50 focus:outline-none">
                        <span class="font-medium text-gray-800">Are there payment plans available?</span>
                        <svg class="faq-icon w-5 h-5 text-brand-purple transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div class="faq-content px-6 pb-0">
                        <div class="pb-4 text-gray-600">
                            Yes, we offer flexible payment plans to make our courses accessible to everyone. You can choose to pay 70% upfront and settle the remaining balance one month after registration.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
// Chef Instructors data
        const chefInstructors = [
            { name: "Chef John", position: "Pastry Instructor", image: "image/TM11.webp" },
            { name: "Chef Tade", position: "African Cuisine Instructor", image: "image/TM12 (1).webp" },
            { name: "Chef Tife", position: "Continental/African Cuisine Instructor", image: "image/TM3.webp" },
            
            { name: "Chef Bose", position: "Cake Making Instructor", image: "image/TM6.webp" },
            { name: "Chef Blessing", position: "Pastry/African Cuisine Instructor", image: "image/TM7.jpg" },
            { name: "Chef Effy", position: "Cake-Making & Sugarcraft Instructor", image: "image/TM8.jpg" },
            { name: "Chef Paul", position: "Continental Cuisine Instructor", image: "image/TM1.jpg" },
        ];

        // Other Staff Members data
        const otherStaff = [
            { name: "Chef Belinda", position: "Culinary Advisor", image: "image/TM10.jpg" },
            { name: "Chef Anwuli", position: "Culinary Supervisor", image: "image/TM4.jpg" },
            { name: "Benjamin", position: "Media Personnel", image: "image/TM9.jpg" },
            { name: "Mrs Obot", position: "Sanitation Officer", image: "image/TM5.jpg" },
        ];

        let showingAll = false;

        function renderChefInstructors() {
            const container = document.getElementById('instructors-container');
            const instructorsToShow = showingAll ? chefInstructors : chefInstructors.slice(0, 4);
            
            container.innerHTML = instructorsToShow.map(instructor => `
                <div class="bg-white border border-gray-200 hover:border-brand-purple transition-all duration-300 group">
                    <div class="relative overflow-hidden">
                        <img src="${instructor.image}" alt="${instructor.name}" class="w-full h-64 object-cover object-top group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-brand opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-lg font-playfair font-semibold text-gray-800 mb-2">${instructor.name}</h3>
                        <p class="text-brand-purple font-medium">${instructor.position}</p>
                    </div>
                </div>
            `).join('');
        }

        function renderOtherStaff() {
            const container = document.getElementById('staff-container');
            
            container.innerHTML = otherStaff.map(staff => `
                <div class="bg-white border border-gray-200 hover:border-brand-purple transition-all duration-300 group">
                    <div class="relative overflow-hidden">
                        <img src="${staff.image}" alt="${staff.name}" class="w-full h-64 object-cover object-top group-hover:scale-105 transition-transform duration-300">
                        <div class="absolute inset-0 bg-gradient-brand opacity-0 group-hover:opacity-20 transition-opacity duration-300"></div>
                    </div>
                    <div class="p-6 text-center">
                        <h3 class="text-lg font-playfair font-semibold text-gray-800 mb-2">${staff.name}</h3>
                        <p class="text-brand-purple font-medium">${staff.position}</p>
                    </div>
                </div>
            `).join('');
        }

        function toggleInstructors() {
            showingAll = !showingAll;
            renderChefInstructors();
            
            const button = document.getElementById('toggle-instructors');
            button.textContent = showingAll ? 'See Less' : 'See More Instructors';
        }

        // Initialize the sections
        document.addEventListener('DOMContentLoaded', function() {
            renderChefInstructors();
            renderOtherStaff();
            
            // Add event listener to toggle button
            document.getElementById('toggle-instructors').addEventListener('click', toggleInstructors);
        });

// FAQ functionality
function initFAQ() {
    const faqTriggers = document.querySelectorAll('.faq-trigger');
    
    faqTriggers.forEach(trigger => {
        trigger.addEventListener('click', () => {
            const faqItem = trigger.parentElement;
            const faqContent = faqItem.querySelector('.faq-content');
            const faqIcon = trigger.querySelector('.faq-icon');
            const isActive = faqContent.classList.contains('active');
            
            // Close all other FAQ items
            document.querySelectorAll('.faq-content').forEach(content => {
                content.classList.remove('active');
            });
            document.querySelectorAll('.faq-icon').forEach(icon => {
                icon.classList.remove('rotate-180');
            });
            
            // Toggle current item
            if (!isActive) {
                faqContent.classList.add('active');
                faqIcon.classList.add('rotate-180');
            }
        });
    });
}

// Initialize everything when DOM loads
document.addEventListener('DOMContentLoaded', () => {
    renderInstructors();
    document.getElementById('toggle-instructors').addEventListener('click', toggleInstructors);
    initFAQ();
});
</script>


@endsection