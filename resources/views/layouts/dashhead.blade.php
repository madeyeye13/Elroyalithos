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
        <link rel="canonical" href="{{ $seo['canonical_url'] }}">
        
        <!-- Open Graph Meta Tags -->
        <meta property="og:title" content="{{ $seo['og_title'] }}">
        <meta property="og:description" content="{{ $seo['og_description'] }}">
        <meta property="og:image" content="{{ $seo['og_image'] }}">
        <meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
        <meta property="og:url" content="{{ $seo['canonical_url'] }}">
        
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
        <meta name="description" content="@yield('description', 'Welcome to ' . config('app.name', 'ElRoyalithos'))">
        <meta name="keywords" content="@yield('keywords', '')">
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
  
    <!-- Fonts and External Resources -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.png') }}?v=2">

    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="{{ asset('mediaquery.css') }}">
    <link rel="stylesheet" href="{{ asset('css/themify-icons.css') }}">

    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

    <!-----------------------FONT------------------------>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!------------AOS--------------->
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>
    <!-- Alpine Plugins -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Alpine Core -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- In your main layout file -->
<link href="https://vjs.zencdn.net/8.6.1/video-js.css" rel="stylesheet">
<script src="https://vjs.zencdn.net/8.6.1/video.min.js"></script>

<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>

@vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/script.js'])

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MDJQYJLLWE"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-MDJQYJLLWE');
</script>

 
</head>

<body>

    <style>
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

        .font-inter { font-family: 'Inter', sans-serif; }
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
        
        .feature-item {
            transform: translateY(0);
            transition: all 0.3s ease;
        }

        header {
            font-family: 'Inter', sans-serif;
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


        /*--------------FOR E-LEARNING COURSE DETAILS PAGE----------*/

        .expanded {
            max-height: 1000px;
            transition: max-height 0.3s ease-in-out;
        }
        
        .collapsed {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-in-out;
        }
        
        .rotate-180 {
            transform: rotate(180deg);
        }
        
        .transition-transform {
            transition: transform 0.3s ease-in-out;
        }

        .star-rating {
            transition: color 0.2s ease;
            cursor: pointer;
        }

        .star-rating:hover {
            transform: scale(1.1);
        }


        /*------------ONLINE COURSE VIEWER-----*/

        .sticky-header {
            position: sticky;
            top: 0;
            z-index: 40;
            background: white;
            border-bottom: 1px solid #e5e7eb;
        }


        /*----------------CHAT STYLE-----------*/


        .chat-bubble-user {
            background: linear-gradient(135deg, #a22a72 0%, #e31f21 100%);
        }
        
        .chat-bubble-admin {
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        }
        
        .chat-bubble-bot {
            background: linear-gradient(135deg, #ddd6fe 0%, #c4b5fd 100%);
        }
        
        .typing-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #9ca3af;
            animation: typing 1.4s infinite ease-in-out;
        }
        
        .typing-indicator:nth-child(1) { animation-delay: -0.32s; }
        .typing-indicator:nth-child(2) { animation-delay: -0.16s; }
        
        @keyframes typing {
            0%, 80%, 100% { transform: scale(0); opacity: 0.5; }
            40% { transform: scale(1); opacity: 1; }
        }
        
        .chat-widget-enter {
            animation: slideInUp 0.3s ease-out;
        }
        
        @keyframes slideInUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .notification-badge {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        /* Scrollbar styling */
        .chat-messages::-webkit-scrollbar {
            width: 4px;
        }
        
        .chat-messages::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 2px;
        }
        
        .chat-messages::-webkit-scrollbar-thumb {
            background: #a22a72;
            border-radius: 2px;
        }
        
        .chat-messages::-webkit-scrollbar-thumb:hover {
            background: #8b1e5f;
        }




</style>

    @include('layouts.dash')


    <!-- Main Content -->
  <main>
    @yield('content')

    <!-- Chatbot Widget -->
    <div id="chatWidget" class="fixed bottom-6 right-6 z-50">
        <!-- Chat Toggle Button -->
        <div id="chatToggle" class="relative">
            <button class="bg-gradient-brand hover:bg-gradient-brand-reverse text-white rounded-full p-4 shadow-lg transition-all duration-300 hover:scale-110">
                <svg id="chatIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                </svg>
                <svg id="closeIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            <!-- Notification Badge -->
            <div id="notificationBadge" class="absolute -top-2 -right-2 bg-brand-red text-white text-xs rounded-full h-6 w-6 flex items-center justify-center notification-badge hidden">
                1
            </div>
        </div>

        <!-- Chat Panel -->
        <div id="chatPanel" class="hidden absolute bottom-16 right-0 w-80 sm:w-96 h-96 bg-white rounded-lg shadow-2xl border overflow-hidden chat-widget-enter">
            <!-- Header -->
            <div class="bg-gradient-brand text-white p-4 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                        <span class="text-sm font-semibold">EB</span>
                    </div>
                    <div>
                        <h3 class="font-semibold">ElBot</h3>
                        <p class="text-xs opacity-90">Typically replies within 1 minute</p>
                    </div>
                </div>
                <div class="flex items-center space-x-1">
                    <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                    <span class="text-xs">Online</span>
                </div>
            </div>

            <!-- Messages Container -->
            <div id="messagesContainer" class="flex-1 p-4 h-64 overflow-y-auto chat-messages bg-gray-50">
                <!-- Messages will be loaded here -->
            </div>

            <!-- Input Area -->
            <div class="border-t bg-white p-4">
                <div id="userInfoSection" class="mb-3 space-y-2">
                    <input type="text" id="userName" placeholder="Your name (optional)" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-purple">
                    <input type="email" id="userEmail" placeholder="Your email (optional)" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:border-brand-purple">
                </div>
                <div class="flex space-x-2">
                    <input type="text" id="messageInput" placeholder="Type your message..." class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-brand-purple" maxlength="1000">
                    <button id="sendButton" class="bg-gradient-brand hover:bg-gradient-brand-reverse text-white px-4 py-2 rounded-lg transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Powered by -->
            <div class="text-center py-2 bg-gray-100 border-t">
                <p class="text-xs text-gray-500">Powered by <span class="text-gradient-brand font-medium">ElRoyalithos</span></p>
            </div>
        </div>
    </div>

    
  </main>

  @include('layouts.footer')


  



    
</body>
</html>