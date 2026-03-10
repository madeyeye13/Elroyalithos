@extends('layouts.app')

@section('title', 'El Royalithos | Contact')
@section('content')


<style>

    /*-------------HERO IMAGE--------------*/

    .hero-bg {
            background-image: url('image/40.jpg');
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


        /* Responsive map styles */
    .map-container iframe {
        width: 100%;
        height: 300px;
        max-width: 100%;
    }
    
    @media (min-width: 728px) {
        .map-container iframe {
            height: 350px;
        }
    }
    
    @media (min-width: 1024px) {
        .map-container iframe {
            height: 450px;
        }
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
                        <span class="text-white font-medium">Contact</span>
                    </li>
                </ol>
            </nav>

            <!-- Main Title -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-white mb-6 animate-fade-in-up">
                Contact
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed animate-fade-in-up max-w-2xl mx-auto">
                Here Is How To Reach Us
            </p>

            <!-- Decorative Line -->
            <div class="flex items-center justify-center mb-8 animate-fade-in-up">
                <div class="h-px bg-white/30 w-16"></div>
                <div class="w-3 h-3 bg-gradient-brand rounded-full mx-4"></div>
                <div class="h-px bg-white/30 w-16"></div>
            </div>

           
        </div>

        
    </section>



<!-- Advanced Contact View Page -->
<section class="max-w-screen-xl mx-auto px-6 py-12 font-inter text-black">
  <h2 class="text-red-700 text-lg md:text-xl uppercase tracking-wide border-b border-black pb-2 mb-10">Get In Touch</h2>

  <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
    {{-- Address --}}
    <div class="flex flex-col gap-3">
      <div class="flex items-center gap-3">
          <svg class="w-5 h-5 text-red-700" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
            <path d="M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z"/>
          </svg>
          <h3 class="font-poppins uppercase text-sm">Address</h3>
        </div>
      <p class="text-sm leading-relaxed">64, Ire-Akari Estate Road Oludegun bus stop Isolo, Lagos</p>
    </div>

    {{-- Phone --}}
    <div class="flex flex-col gap-3">
      <div class="flex items-center gap-3">
          <svg class="w-5 h-5 text-red-700" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
            <path d="M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 167c13.7-11.2 18.4-30 11.6-46.3l-40-96z"/>
          </svg>
          <h3 class="font-poppins uppercase text-sm">Phone</h3>
        </div>
      <a href="tel:+2348023343712" class="text-sm hover:text-red-700">0802 334 3712</a>
      
      <a href="tel:+23480271688852" class="text-sm hover:text-red-700">0802 716 8885</a>
    </div>

    {{-- Email --}}
    <div class="flex flex-col gap-3">
      <div class="flex items-center gap-3">
          <svg class="w-5 h-5 text-red-700" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
            <path d="M48 64C21.5 64 0 85.5 0 112c0 15.1 7.1 29.3 19.2 38.4L236.8 313.6c11.4 8.5 27 8.5 38.4 0L492.8 150.4c12.1-9.1 19.2-23.3 19.2-38.4c0-26.5-21.5-48-48-48L48 64zM0 176L0 384c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-208L294.4 339.2c-22.8 17.1-54 17.1-76.8 0L0 176z"/>
          </svg>
          <h3 class="font-poppins uppercase text-sm">Email</h3>
        </div>
      <a href="mailto:royalithos@gmail.com" class="text-sm hover:text-red-700">royalithos@gmail.com</a>
    </div>

    {{-- Hours --}}
    <div class="flex flex-col gap-3">
  <div class="flex items-center gap-3">
  <svg class="w-5 h-5 text-red-700" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
    <path d="M256 0a256 256 0 1 1 0 512A256 256 0 1 1 256 0zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z"/>
  </svg>
  <h3 class="font-poppins uppercase text-sm">Hours</h3>
</div>
  <p class="text-sm leading-relaxed whitespace-pre-line">
    Monday - Thursday 
    10 am - 3 pm
    (Closing time may differ)

    Saturdays - Part-time classes from 9 am to 4 pm.

    Sunday: Closed.
  </p>
</div>


    {{-- Direction / Map --}}
    <div class="flex flex-col gap-3 lg:col-span-2">
      <div class="flex items-center gap-3">
  <svg class="w-5 h-5 text-red-700" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512">
    <path d="M408 120c0 54.6-73.1 151.9-105.2 192c-7.7 9.6-22 9.6-29.6 0C241.1 271.9 168 174.6 168 120C168 53.7 221.7 0 288 0s120 53.7 120 120zm8 80.4c3.5-6.9 6.7-13.8 9.6-20.6c.5-1.2 1-2.5 1.5-3.7l116-46.4C558.9 123.4 576 135 576 152l0 270.8c0 9.8-6 18.6-15.1 22.3L416 503l0-302.6zM137.6 138.3c2.4 14.1 7.2 28.3 12.8 41.5c2.9 6.8 6.1 13.7 9.6 20.6l0 251.4L32.9 502.7C17.1 509 0 497.4 0 480.4L0 209.6c0-9.8 6-18.6 15.1-22.3l122.6-49zM327.8 332c13.9-17.4 35.7-45.7 56.2-77l0 249.3L192 449.4 192 255c20.5 31.3 42.3 59.6 56.2 77c20.5 25.6 59.1 25.6 79.6 0zM288 152a40 40 0 1 0 0-80 40 40 0 1 0 0 80z"/>
  </svg>
  <h3 class="font-poppins uppercase text-sm">Direction</h3>
</div>
      <div class="map-container">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15855.735274821549!2d3.3039064915154888!3d6.530043123499863!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x103b8e5bfa3e219b%3A0xb5dad316207663cd!2sEL%20Royalithos%20Catering%20Institute!5e0!3m2!1sen!2sng!4v1750080954680!5m2!1sen!2sng" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>

</section>
@endsection