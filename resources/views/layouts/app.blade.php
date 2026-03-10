<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Dynamic Title -->
    <title>@yield('title', (isset($seo['title']) ? $seo['title'] : config('app.name', 'ElRoyalithos')))</title>
    
    <!-- SEO Meta Tags -->
    @if(isset($seo))
        <meta name="description" content="{{ $seo['description'] }}">
        @if(isset($seo['keywords']) && is_array($seo['keywords']))
            <meta name="keywords" content="{{ implode(', ', $seo['keywords']) }}">
        @endif
        <link rel="canonical" href="{{ $seo['canonical_url'] ?? url()->current() }}">
        
        <!-- Open Graph Meta Tags -->
        <meta property="og:title" content="{{ $seo['og_title'] }}">
        <meta property="og:description" content="{{ $seo['og_description'] }}">
        <meta property="og:image" content="{{ $seo['og_image'] }}">
        <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
        <meta property="og:url" content="{{ $seo['canonical_url'] }}">
        
        <link rel="alternate"
      href="https://elroyalithos.com/blog/feed/rss"
      type="application/rss+xml"
      title="EL Royalithos Culinary School - Blog RSS Feed">
        
        <!-- Twitter Card Meta Tags -->
        <meta name="twitter:card" content="{{ $seo['twitter_card'] ?? 'summary_large_image' }}">
        <meta name="twitter:title" content="{{ $seo['twitter_title'] }}">
        <meta name="twitter:description" content="{{ $seo['twitter_description'] }}">
        <meta name="twitter:image" content="{{ $seo['twitter_image'] }}">
        
        <!-- Article specific meta tags -->
        @if(isset($seo['published_time']))
            <meta property="article:published_time" content="{{ $seo['published_time'] }}">
        @endif
        @if(isset($seo['modified_time']))
            <meta property="article:modified_time" content="{{ $seo['modified_time'] }}">
        @endif
        @if(isset($seo['author']))
            <meta property="article:author" content="{{ $seo['author'] }}">
        @endif
        @if(isset($seo['section']))
            <meta property="article:section" content="{{ $seo['section'] }}">
        @endif
        
        <!-- Structured Data -->
        @if(isset($seo['structured_data']))
            <script type="application/ld+json">
                {!! json_encode($seo['structured_data'], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
            </script>
        @endif
    @else
        <!-- Default meta tags when no SEO data is available -->
        <meta name="description" content="@yield('description', 'Welcome to Elroyalithos Catering Institute — empowering future chefs with world-class culinary training, hands-on experience, and expert mentorship in a vibrant learning environment.')">
        <meta name="keywords" content="@yield('keywords', '')">
        <link rel="canonical" href="{{ url()->current() }}">
    @endif
    
    <!-- Additional structured data -->
    @if(isset($faqSchema))
        <script type="application/ld+json">
            {!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
    
    @if(isset($howToSchema))
        <script type="application/ld+json">
            {!! json_encode($howToSchema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
        </script>
    @endif
    
    @if (!empty($noindex))
        <meta name="robots" content="noindex, nofollow">
    @endif

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.png') }}?v=2">

    <!-- CRITICAL: Optimized preconnect to external domains -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com">
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="preconnect" href="https://elroyalithos.com">

    <!-- CRITICAL: Inline font-display CSS for immediate fallback -->
    <style>
        /* Font fallback stack with system fonts */
        :root {
            --font-inter: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --font-playfair: 'Playfair Display', Georgia, 'Times New Roman', serif;
            --font-poppins: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        /* Prevent flash of unstyled text */
        .font-inter, .font-poppins, .font-playfair {
            font-display: swap;
        }

        /* Base styles with system font fallbacks */
        body {
            font-family: var(--font-inter);
        }

        #testimonial {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            justify-content: center;
            align-items: center;
            align-content: center;
            justify-items: center;
            width: 100%;
        }

        [x-cloak] { display: none; }

        .grid-indigo {
            background-image: radial-gradient(#a22a72 2px, transparent 2px);
            background-size: 16px 16px;
        }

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

        .font-inter { font-family: var(--font-inter); }
        .font-playfair { font-family: var(--font-playfair); }
        .font-poppins { font-family: var(--font-poppins); }
        
        .feature-item {
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        header {
            font-family: var(--font-inter);
        }

        .feature-item:hover {
            transform: translateY(-4px);
        }
        
        .icon-container {
            transition: all 0.3s ease;
        }
        
        .feature-item:hover .icon-container {
            transform: scale(1.1);
        }
        
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .stagger-animation {
            animation-delay: calc(var(--delay) * 0.1s);
        }

        .scrollbar-none::-webkit-scrollbar {
          display: none;
        }
        .scrollbar-none {
          -ms-overflow-style: none;
          scrollbar-width: none;
        }

        .newsletter-input:focus {
            outline: none;
            border-color: #e31f21;
            box-shadow: 0 0 0 2px rgba(227, 31, 33, 0.1);
        }
    </style>

    <!-- CRITICAL: Inline Google Fonts CSS to prevent render blocking -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"></noscript>

    <!-- NON-CRITICAL: Preload and defer remaining CSS -->
  
    
    <!-- Preload critical video with higher priority -->
    <!--<link rel="preload" as="video" href="{{ asset('image/ElRoyalithos-catering-institute-classrooms-v2.webm') }}" type="video/webm" fetchpriority="high">-->
    <link rel="preload" as="image" href="{{ asset('image/Elroyalithos-thumbnail-optimized.webp') }}" type="image/webp" fetchpriority="high">
    
    
    <!-- CONDITIONAL: Load only when needed -->
    @if(isset($hasEditor) && $hasEditor)
        <link rel="preload" href="https://cdn.quilljs.com/1.3.6/quill.snow.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="https://cdn.quilljs.com/1.3.6/quill.snow.css"></noscript>
    @endif

    @if(isset($hasVideo) && $hasVideo)
        <link rel="preload" href="https://vjs.zencdn.net/8.6.1/video-js.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
        <noscript><link rel="stylesheet" href="https://vjs.zencdn.net/8.6.1/video-js.css"></noscript>
    @endif

    <!-- KEEP YOUR VITE ASSETS AS IS -->
    @vite(['resources/css/app.css', 'resources/css/style.css', 'resources/js/app.js', 'resources/js/script.js'])

    <!-- ANALYTICS: Defer for better performance -->
    <script>
        // Defer analytics loading
        window.addEventListener('load', function() {
            // Load Ahrefs Analytics
            const ahrefsScript = document.createElement('script');
            ahrefsScript.src = 'https://analytics.ahrefs.com/analytics.js';
            ahrefsScript.setAttribute('data-key', 'U1WIXZkGbnrvjqud478grQ');
            ahrefsScript.async = true;
            document.head.appendChild(ahrefsScript);
            
            // Load Google Analytics
            const gtag = document.createElement('script');
            gtag.src = 'https://www.googletagmanager.com/gtag/js?id=G-MDJQYJLLWE';
            gtag.async = true;
            document.head.appendChild(gtag);
            
            gtag.onload = function() {
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());
                gtag('config', 'G-MDJQYJLLWE');
            };
        });
    </script>
</head>
<body>

    @include('layouts.navigation')

    <!-- Main Content -->
    <main>
        @yield('content')

        <!-------------------WHATSAPP---------------->

        <!-- Sticky WhatsApp Icon -->
        <div class="whatsapp-sticky">
            <a href="https://wa.me/2348023343712" class="whatsapp-btn" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp">
                <svg viewBox="0 0 24 24" fill="currentColor">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.893 3.106"/>
                </svg>
                <div class="whatsapp-tooltip">Chat with us on WhatsApp!</div>
            </a>
        </div>

        
    </main>

    @include('layouts.footer')

    <!-- Optimized JavaScript Loading -->
    <script>
        // Defer non-critical JavaScript
        window.addEventListener('load', function() {
            // Load Alpine.js
            const alpineCollapse = document.createElement('script');
            alpineCollapse.src = 'https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js';
            alpineCollapse.defer = true;
            document.head.appendChild(alpineCollapse);
            
            const alpineCore = document.createElement('script');
            alpineCore.src = 'https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js';
            alpineCore.defer = true;
            document.head.appendChild(alpineCore);
            
            // Load GSAP only when needed
            @if(isset($needsGSAP) && $needsGSAP)
                const gsap = document.createElement('script');
                gsap.src = 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js';
                gsap.defer = true;
                document.head.appendChild(gsap);
            @endif
            
            // Load Pusher only when needed
            @if(isset($needsPusher) && $needsPusher)
                const pusher = document.createElement('script');
                pusher.src = 'https://js.pusher.com/8.2.0/pusher.min.js';
                pusher.defer = true;
                document.head.appendChild(pusher);
            @endif
            
            // Load Video.js only when needed
            @if(isset($hasVideo) && $hasVideo)
                const videojs = document.createElement('script');
                videojs.src = 'https://vjs.zencdn.net/8.6.1/video.min.js';
                videojs.defer = true;
                document.head.appendChild(videojs);
            @endif
        });
    </script>
  
</body>
</html>