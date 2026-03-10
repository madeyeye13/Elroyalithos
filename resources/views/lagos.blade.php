@extends('layouts.app')

@section('content')

<style>
    .hero-bg {
        background-image: url('image/49.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
    }

    .overlay {
        background: linear-gradient(135deg, rgba(0, 0, 0, 0.7) 0%, rgba(0, 0, 0, 0.5) 100%);
    }

    .animate-fade-in-up {
        animation: fadeInUp 1s ease-out forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .animate-fade-in-up-delay {
        animation: fadeInUp 1s ease-out 0.3s forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    .animate-fade-in-up-delay-2 {
        animation: fadeInUp 1s ease-out 0.6s forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .btn-clean {
        transition: all 0.3s ease;
    }

    .btn-clean:hover {
        transform: translateY(-2px);
    }

    /* Mobile - Default */
    .hero-title {
        font-size: 2rem;
        line-height: 1.1;
    }

    /* Tablet - min-width: 728px */
    @media (min-width: 728px) {
        .hero-title {
            font-size: 3rem;
            line-height: 1.1;
        }
        
        .hero-description {
            font-size: 1.125rem;
        }
        
        .hero-button {
            padding: 1rem 2rem;
            font-size: 1.125rem;
        }
    }

    /* Desktop - min-width: 1024px */
    @media (min-width: 1024px) {
        .hero-title {
            font-size: 4.5rem;
            line-height: 1.1;
        }
        
        .hero-description {
            font-size: 1.5rem;
        }
        
        .hero-button {
            padding: 1.25rem 2.5rem;
            font-size: 1.25rem;
        }
    }


    /* Mobile - Default  FEATURED COURSE*/
    .section-titlee {
        font-size: 2rem;
        line-height: 1.2;
        
    }

    .courses-grid {
        display: flex;
        flex-direction: column;
        gap: 2rem;
        align-items: center;
    }

    .courses-column {
        width: 100%;
        max-width: 400px;
    }

    .course-link {
        font-size: 1rem;
        padding: 0.75rem 1rem;
        border-left: 3px solid transparent;
        transition: all 0.3s ease;
    }

    .course-link:hover {
        border-left-color: #a22a72;
        padding-left: 1.5rem;
        background-color: rgba(162, 42, 114, 0.05);
    }

    .separator-img {
        width: 100%;
        height: 170px;
        object-fit: cover;
    }

    /* Tablet - min-width: 728px */
    @media (min-width: 728px) {
        .section-title {
            font-size: 2.5rem;
            line-height: 1.2;
        }

        .courses-grid {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 3rem;
            align-items: start;
        }

        .courses-column {
            max-width: none;
        }

        .course-link {
            font-size: 1.125rem;
            padding: 1rem 1.25rem;
        }

        .separator-img {
            width: 100%;
            height: 200px;
        }
    }

    /* Desktop - min-width: 1024px */
    @media (min-width: 1024px) {
        .section-title {
            font-size: 3rem;
            line-height: 1.2;
        }

        .courses-grid {
            gap: 4rem;
        }

        .course-link {
            font-size: 1.25rem;
            padding: 1.25rem 1.5rem;
        }

        .course-link:hover {
            padding-left: 2rem;
        }

        .separator-img {
            width: 100%;
            height: 250px;
        }
    }



</style>

<section class="relative min-h-screen hero-bg flex items-center justify-center" aria-label="Hero section showcasing culinary training at EL Royalithos Culinary School in Lagos">

    <!-- Overlay -->
    <div class="absolute inset-0 overlay"></div>
    
    <!-- Content -->
    <div class="relative z-10 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="space-y-8">
            <!-- Main Heading -->
            <h1 class="hero-title font-playfair font-bold text-white leading-tight animate-fade-in-up">
                #1 Best 
                <span class="text-gradient-brand">Culinary School</span> 
                In Lagos
            </h1>
            
            <!-- Description -->
            <div class="max-w-4xl mx-auto animate-fade-in-up-delay">
                <p class="hero-description font-poppins text-gray-200 leading-relaxed">
                    EL Royalithos Culinary Institute offers expert chef training, professional baking classes, and hands-on culinary education in Lagos. Join the top culinary school in Nigeria and transform your passion into a profession.
                </p>
            </div>
            
            <!-- CTA Button -->
            <div class="animate-fade-in-up-delay-2">
                <a href="https://elroyalithos.com"><button class="hero-button font-poppins inline-flex items-center px-6 py-3 font-semibold text-white bg-gradient-brand hover:bg-gradient-brand-reverse btn-clean transition-all duration-300 transform hover:scale-105">
                    Learn More
                    <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </button></a>
            </div>
            
            <!-- Decorative Elements -->
            <div class="absolute top-1/4 left-10 w-20 h-20 bg-brand-purple opacity-20 rounded-full blur-xl animate-pulse"></div>
            <div class="absolute bottom-1/4 right-10 w-16 h-16 bg-brand-red opacity-20 rounded-full blur-xl animate-pulse" style="animation-delay: 1s;"></div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 border-white rounded-full flex justify-center">
            <div class="w-1 h-3 bg-white rounded-full mt-2 animate-pulse"></div>
        </div>
    </div>
</section>

<!-- Featured Courses Section -->
<section class="py-12 bg-gray-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- ✅ Screen reader friendly section heading -->
        <h2 class="sr-only">EL Royalithos Culinary School Programs</h2>

        <!-- Section Header -->
        <div class="text-center mb-12">
            <h3 class="section-titlee font-playfair font-bold text-gradient-brand mb-4">
                Featured Culinary Courses
            </h3>
            <p class="text-gray-600 text-base max-w-2xl mx-auto">
                Explore top-rated chef training, culinary arts programs, and specialized baking courses designed for aspiring professionals and passionate home cooks.
            </p>
        </div>

        <!-- Courses Grid -->
        <div class="courses-grid">
            <!-- First Column - Main Courses -->
            <div class="courses-column">
                <div class="course-list space-y-4">
                    <a href="https://elroyalithos.com/academy/professional-chef-course" class="course-link font-poppins text-gray-700 hover:text-brand-purple transition-colors duration-300 block">
                        Professional Chef Course (Beginner to Advanced)
                    </a>
                    <a href="https://elroyalithos.com/academy/culinary-courses" class="course-link font-poppins text-gray-700 hover:text-brand-purple transition-colors duration-300 block">
                        Culinary Arts Courses (Beginner To Advanced)
                    </a>
                    <a href="https://elroyalithos.com/academy/cake-making-and-sugarcraft" class="course-link font-poppins text-gray-700 hover:text-brand-purple transition-colors duration-300 block">
                        Cake Making & Sugarcraft Class (Beginner To Advanced)
                    </a>
                </div>
            </div>

            <!-- Separator Image -->
            <div class="separator-image flex justify-center items-center">
                <img src="image/47.jpg" alt="Culinary Training and Chef Academy" class="separator-img">
            </div>

            <!-- Second Column - Additional Options -->
            <div class="courses-column">
                <div class="course-list space-y-4">
                    <a href="{{ route('e-learning.index') }}"  class="course-link font-poppins text-gray-700 hover:text-brand-purple transition-colors duration-300 block">
                        Online Culinary Course & Certificate
                    </a>
                    <a href="{{ route('academy') }}"  class="course-link font-poppins text-gray-700 hover:text-brand-purple transition-colors duration-300 block">
                        Explore Our Chef Academy
                    </a>
                    <a href="{{ route('about') }}" class="course-link font-poppins text-gray-700 hover:text-brand-purple transition-colors duration-300 block">
                        About EL Royalithos Culinary School
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Location & Contact Info -->

<section class="bg-white py-16">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid md:grid-cols-2 gap-12 items-start">
      <!-- Text Content -->
      <div>
        <a href="{{ url('/') }}" style="text-decoration:none"><h2 class="text-2xl font-playfair font-bold text-gradient-brand mb-4">
          Visit EL Royalithos Culinary School 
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


<!-- FAQs Section -->
<section class="bg-gray-50 py-16">
  <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-10">
      <h2 class="text-2xl md:text-3xl font-playfair font-bold text-gradient-brand">
        Frequently Asked Questions
      </h2>
      <p class="mt-2 text-gray-600 text-base">
        Got questions about our culinary programs, classes, or registration process? We’ve answered some of the most common ones here.
      </p>
    </div>

    <div class="space-y-8">
      <!-- FAQ 1 -->
      <div>
        <h3 class="text-lg font-semibold text-brand-purple">
          Do I need experience to enroll in your culinary school?
        </h3>
        <p class="text-gray-700 mt-2">
          No prior experience is required. Our culinary programs are designed for all levels — whether you're just starting or already skilled in the kitchen. Learn more about our <a href="https://elroyalithos.com/academy/culinary-courses" class="text-brand-purple underline hover:no-underline">beginner-friendly culinary courses</a>.
        </p>
      </div>

      <!-- FAQ 2 -->
      <div>
        <h3 class="text-lg font-semibold text-brand-purple">
          Do you offer weekend or part-time classes?
        </h3>
        <p class="text-gray-700 mt-2">
          Yes. We offer Saturday part-time classes from 9am to 2pm and 2pm - 6pm. This is perfect for working professionals or students balancing other commitments. Check out our <a href="{{ route('academy') }}" class="text-brand-purple underline hover:no-underline">course schedule</a> for more.
        </p>
      </div>

      <!-- FAQ 3 -->
      <div>
        <h3 class="text-lg font-semibold text-brand-purple">
          Can I take your culinary programs online?
        </h3>
        <p class="text-gray-700 mt-2">
          Absolutely. Our <a href="{{ route('e-learning.index') }}"class="text-brand-purple underline hover:no-underline">online culinary classes</a> let you learn from home at your own pace. You'll still receive expert instruction and a certificate upon completion.
        </p>
      </div>

      <!-- FAQ 4 -->
      <div>
        <h3 class="text-lg font-semibold text-brand-purple">
          How do I register or apply for a culinary course?
        </h3>
        <p class="text-gray-700 mt-2">
          You can start by visiting our <a href="/academy" class="text-brand-purple underline hover:no-underline">Academy page</a> to explore available courses. From there, click "Enroll Now" or reach out to us through our <a href="{{ route('contact') }}" class="text-brand-purple underline hover:no-underline">contact form</a> or by phone.
        </p>
      </div>

      <!-- FAQ 5 -->
      <div>
        <h3 class="text-lg font-semibold text-brand-purple">
          Will I receive a certificate after completing a course?
        </h3>
        <p class="text-gray-700 mt-2">
          Yes, all students who successfully complete any of our professional or short-term culinary programs receive a certificate from EL Royalithos Culinary School.
        </p>
      </div>
    </div>
  </div>
</section>





@endsection