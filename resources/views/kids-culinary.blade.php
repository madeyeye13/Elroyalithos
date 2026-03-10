@extends('layouts.app')

@section('content')

<section class="bg-white py-12 px-4 md:px-8">
  <div class="max-w-4xl mx-auto">
    
    <!-- Header with Logo -->
    <div class="text-center mb-8">
      
      <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-gradient-brand mb-4 leading-tight">
        Kids Culinary Adventure 2025
      </h1>
      <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-3xl mx-auto leading-relaxed">
        Give your child the gift of culinary skills that will last a lifetime. Join our culinary class for teens & discover the art of cooking where we're creating memories one recipe at a time!
      </p>
    </div>

    <!-- Image Gallery -->
    <!-- Image Gallery -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-12">
    <div class="bg-gray-100 h-80 flex items-center justify-center">
        <img src="image/kids1.jpg" alt="Kids Cooking Class" class="h-full w-full object-cover">
    </div>
    <div class="bg-gray-100 h-80 flex items-center justify-center">
        <img src="image/kids2.jpg" alt="Student Activities" class="h-full w-full object-cover">
    </div>
    <div class="bg-gray-100 h-80 flex items-center justify-center">
        <img src="image/kids3.jpg"  alt="Culinary Creations" class="h-full w-full object-cover">
    </div>
    </div>


    <!-- Main Content -->
    <div class="mb-12">
      <h2 class="text-2xl md:text-3xl font-playfair font-bold text-gradient-brand mb-6 text-center">
        Ignite Your Child's Culinary Passion This Summer!
      </h2>
      <p class="text-lg text-gray-700 leading-relaxed mb-8 text-center max-w-3xl mx-auto">
        At EL Royalithos Catering Institute, we believe that cooking skills are life skills. This August, we're opening our kitchen doors to young aspiring chefs for an unforgettable culinary journey. Our Kids Summer Class 2025 offers children a hands-on opportunity to explore the wonderful world of food in a fun, safe, and educational environment.
      </p>
    </div>

    <!-- Course Details in Two Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-12">
      
      <!-- Left Column - Session Details -->
      <div>
        <h3 class="text-xl md:text-2xl font-bold text-gray-800 mb-6">Course Schedule:</h3>
        
        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-2">Session Duration:</h4>
          <p class="text-gray-700 mb-2">
            <span class="font-medium">4th - 15th August, 2025</span><br>
            Monday - Thursday (4 days a week)
          </p>
          <p class="text-gray-700 mb-4">
            <span class="font-medium">Time:</span> 10:00 AM - 3:00 PM
          </p>
        </div>

        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-2">Age Range:</h4>
          <p class="text-gray-700 mb-4">10 - 16 years old</p>
        </div>

        <div class="mb-6">
          <h4 class="text-lg font-semibold text-gray-800 mb-2">Investment:</h4>
          <div class="space-y-2">
            <p class="text-gray-700">
              <span class="font-medium">Registration Fee:</span> ₦120,000
            </p>
            <p class="text-gray-700">
              <span class="font-medium text-green-600">Early Bird Special:</span> ₦100,000 
              <span class="text-sm text-gray-600">(Payment made on or before 25th July)</span>
            </p>
          </div>
        </div>

        <div>
          <h4 class="text-lg font-semibold text-gray-800 mb-2">Location:</h4>
          <p class="text-gray-700">
            64, Ire Akari Estate Road, Oludegun<br>
            Bust Stop, Isolo, Lagos
          </p>
        </div>
      </div>

      <!-- Right Column - Flyer Display -->
      <div class="flex flex-col">
        <div class="bg-gray-50 border-2 border-gray-200 p-4 h-96 lg:h-full overflow-hidden">
          <img src="{{ asset('image/ELR.jpg') }}" alt="Course Flyer" class="w-full h-full object-contain">
        </div>
      </div>
    </div>
    <!-- Course Content Description -->
    <div class="mb-12">
      <p class="text-lg text-gray-700 leading-relaxed mb-8 text-center max-w-3xl mx-auto">
        The session runs for a comprehensive period, providing ample time for your child to develop fundamental cooking techniques, explore diverse flavors, and build confidence in the kitchen. Under the expert guidance of our professional chefs, children will learn everything from kitchen safety and food hygiene to creative food preparation and presentation.
      </p>
    </div>

    <!-- What Your Child Will Learn -->
    <div class="mb-12">
      <h3 class="text-2xl md:text-3xl font-playfair font-bold text-gray-800 mb-8 text-center">
        What Your Child Will Experience
      </h3>
      
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-4xl mx-auto">
        <div class="flex items-start">
          <div class="w-2 h-2 bg-red-600 mt-3 mr-4 flex-shrink-0"></div>
          <div>
            <h4 class="font-semibold text-gray-800 mb-2">Essential Cooking Techniques</h4>
            <p class="text-gray-700 text-sm">Master fundamental cooking methods appropriate for their age group</p>
          </div>
        </div>
        
        <div class="flex items-start">
          <div class="w-2 h-2 bg-red-600 mt-3 mr-4 flex-shrink-0"></div>
          <div>
            <h4 class="font-semibold text-gray-800 mb-2">Kitchen Safety & Sanitation</h4>
            <p class="text-gray-700 text-sm">Learn proper food hygiene and safe kitchen practices</p>
          </div>
        </div>
        
        <div class="flex items-start">
          <div class="w-2 h-2 bg-red-600 mt-3 mr-4 flex-shrink-0"></div>
          <div>
            <h4 class="font-semibold text-gray-800 mb-2">Continental Cuisine</h4>
            <p class="text-gray-700 text-sm">Explore international flavors and cooking styles</p>
          </div>
        </div>
        
        <div class="flex items-start">
          <div class="w-2 h-2 bg-red-600 mt-3 mr-4 flex-shrink-0"></div>
          <div>
            <h4 class="font-semibold text-gray-800 mb-2">Local Cuisine</h4>
            <p class="text-gray-700 text-sm">Discover traditional recipes and local ingredients</p>
          </div>
        </div>
        
        <div class="flex items-start">
          <div class="w-2 h-2 bg-red-600 mt-3 mr-4 flex-shrink-0"></div>
          <div>
            <h4 class="font-semibold text-gray-800 mb-2">Pastries & Baking</h4>
            <p class="text-gray-700 text-sm">Learn the art of pastry making and baking techniques</p>
          </div>
        </div>
        
        <div class="flex items-start">
          <div class="w-2 h-2 bg-red-600 mt-3 mr-4 flex-shrink-0"></div>
          <div>
            <h4 class="font-semibold text-gray-800 mb-2">Cake Decoration</h4>
            <p class="text-gray-700 text-sm">Build confidence and creativity through cake making and decoration</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Call to Action -->
    <div class="text-center bg-gray-50 py-12 px-8">
      <h3 class="text-2xl md:text-3xl font-playfair font-bold text-gradient-brand mb-4">
        Reserve Your Child's Spot Today!
      </h3>
      <p class="text-lg text-gray-700 mb-8 max-w-2xl mx-auto">
        Spaces fill quickly for our popular summer program. Limited slots available - secure your child's culinary adventure by contacting us.
      </p>
      
      <div class="mb-8">
        <a href="https://paystack.shop/pay/elroyalithos"><button class="bg-red-600 hover:bg-red-700 text-white font-bold py-4 px-8 text-lg transition-colors duration-300 mb-6">
          APPLY NOW
        </button></a>
      </div>

      <!-- Contact Information -->
      <div class="space-y-3 text-gray-700">
        <div class="flex items-center justify-center">
          <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
            <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/>
          </svg>
          <span class="font-semibold">Phone: 080 2497 7950</span>
        </div>
        <div class="flex items-center justify-center">
          <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
          </svg>
          <span class="font-semibold">Email: royalithos@gmail.com</span>
        </div>
        <div class="flex items-center justify-center">
          <svg class="w-5 h-5 mr-2 text-red-600" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zM10 2a8 8 0 100 16 8 8 0 000-16zm0 2c-.076 0-.232.032-.465.262-.238.234-.497.623-.737 1.182-.389.907-.673 2.142-.766 3.556h3.936c-.093-1.414-.377-2.649-.766-3.556-.24-.559-.499-.948-.737-1.182C10.232 4.032 10.076 4 10 4zm3.971 5c-.089-1.546-.383-2.97-.837-4.118A6.004 6.004 0 0115.917 9h-1.946zm-2.003 2H8.032c.093 1.414.377 2.649.766 3.556.24.559.499.948.737 1.182.233.23.389.262.465.262.076 0 .232-.032.465-.262.238-.234.497-.623.737-1.182.389-.907.673-2.142.766-3.556zm1.166 4.118c.454-1.148.748-2.572.837-4.118h1.946a6.004 6.004 0 01-2.783 4.118zm-6.268 0C6.412 13.97 6.118 12.546 6.03 11H4.083a6.004 6.004 0 002.783 4.118z" clip-rule="evenodd"/>
          </svg>
          <span class="font-semibold">Website: https://elroyalithos.com</span>
        </div>
      </div>
    </div>

  </div>
</section>

@endsection