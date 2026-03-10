@extends ('layouts.app')
@section('title', 'El Royalithos | Blog')

@section('head')
    <x-seo-head />
@endsection



@section('content')

<style>
    /*-------------FOR BLOGS--------*/

         .hero-bg {
            background-image: url('https://images.unsplash.com/photo-1545623067-8d28f65cb806?q=1920&h=1080&fit=crop&crop=center');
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

        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-in {
            animation: slideIn 1.2s ease-out 0.3s both;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Hide scroll indicator on mobile and tablet */
        .scroll-indicator {
            display: none;
        }

        /* Show scroll indicator only on desktop */
        @media (min-width: 1024px) {
            .scroll-indicator {
                display: block;
            }
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

</style>


<!-- Blog Hero Section -->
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
                        <span class="text-white font-medium">Blogs</span>
                    </li>
                </ol>
            </nav>

            <!-- Main Title -->
            <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-white mb-6 animate-fade-in-up">
                Blogs
            </h1>
            
            <!-- Subtitle -->
            <p class="text-xl md:text-2xl text-white/90 mb-8 leading-relaxed animate-fade-in-up max-w-2xl mx-auto">
                Discover culinary insights, cooking tips, and stories from our professional kitchen
            </p>

            <!-- Decorative Line -->
            <div class="flex items-center justify-center mb-8 animate-fade-in-up">
                <div class="h-px bg-white/30 w-16"></div>
                <div class="w-3 h-3 bg-gradient-brand rounded-full mx-4"></div>
                <div class="h-px bg-white/30 w-16"></div>
            </div>

            <!-- Search Bar -->
            <div class="max-w-md mx-auto animate-fade-in-up">
                <div class="relative">
                    <input 
                        type="text" 
                        placeholder="Search articles..."
                        class="w-full px-6 py-4 bg-white/10 backdrop-blur-sm text-white placeholder-white/70 border border-white/20 rounded-full focus:outline-none focus:ring-2 focus:ring-white/30 focus:border-white/40 transition-all duration-300"
                    >
                    <button class="absolute right-3 top-1/2 transform -translate-y-1/2 w-10 h-10 bg-gradient-brand rounded-full flex items-center justify-center hover:bg-gradient-brand-reverse transition-all duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator - Only visible on desktop -->
        <div class="scroll-indicator absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce cursor-pointer" onclick="scrollToNext()">
            <div class="w-6 h-10 border-2 border-white/40 rounded-full flex justify-center">
                <div class="w-1 h-3 bg-white/60 rounded-full mt-2 animate-pulse"></div>
            </div>
        </div>
    </section>


<!----------------------------------BLOG PAGE---------->

    <section class="py-10">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        
        <!-- Sidebar for Desktop -->
        <aside class="hidden md:block md:col-span-1 space-y-4">
            <!-- Search Form -->
            <form method="GET" action="{{ route('blog.search') }}">
                <input type="text" name="q" value="{{ request('search') }}" placeholder="Search..." 
                       class="w-full px-3 py-2 border border-gray-300">
            </form>
            
            <div class="text-sm font-semibold text-gray-600">Blog Categories</div>
            <ul class="space-y-2 text-sm">
                <li>
                    <a href="{{ route('blog.index') }}" 
                       class="block py-1 px-2 {{ !request('category') ? 'bg-gray-100 font-semibold text-brand-purple' : 'hover:text-brand-purple' }}">
                        View all
                    </a>
                </li>
                @foreach($categories as $category)
                <li>
                    <a href="{{ route('blog.category', $category->slug) }}" 
                       class="block py-1 px-2 {{ request()->route('category') && request()->route('category')->id === $category->id ? 'bg-gray-100 font-semibold text-brand-purple' : 'hover:text-brand-purple' }}">
                        {{ $category->name }} 
                        @if($category->published_posts_count > 0)
                            <span class="text-xs text-gray-400">({{ $category->published_posts_count }})</span>
                        @endif
                    </a>
                </li>
                @endforeach
            </ul>

            @if($allTags->isNotEmpty())
            <div class="text-sm font-semibold text-gray-600 mt-6">Popular Tags</div>
            <div class="flex flex-wrap gap-2 mt-2">
                @foreach($allTags->take(10) as $tag)
                <a href="{{ route('blog.tag', $tag) }}" 
                   class="text-xs px-2 py-1 bg-gray-100 hover:bg-brand-purple hover:text-white transition-colors">
                    {{ $tag }}
                </a>
                @endforeach
            </div>
            @endif
        </aside>

        <!-- Mobile Filter Toggle -->
        <div class="block md:hidden mb-6">
            <button onclick="toggleFilter()" class="flex items-center gap-2 px-4 py-2 border text-sm font-medium text-white bg-brand-purple hover:bg-purple-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"></path>
                </svg>
                Filter
            </button>
            <div id="mobileFilter" class="hidden mt-4 border p-4 space-y-2 bg-gray-50 text-sm">
                <div class="font-semibold text-gray-600">Categories</div>
                <ul class="space-y-2">
                    <li><a href="{{ route('blog.index') }}" class="block hover:text-brand-purple">View all</a></li>
                    @foreach($categories as $category)
                    <li>
                        <a href="{{ route('blog.category', $category->slug) }}" class="block hover:text-brand-purple">
                            {{ $category->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>

                @if($allTags->isNotEmpty())
                <div class="font-semibold text-gray-600 mt-4">Tags</div>
                <div class="flex flex-wrap gap-2 mt-2">
                    @foreach($allTags->take(8) as $tag)
                    <a href="{{ route('blog.tag', $tag) }}" 
                       class="text-xs px-2 py-1 bg-gray-200 hover:bg-brand-purple hover:text-white transition-colors">
                        {{ $tag }}
                    </a>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        <!-- Blog Cards -->
        <div class="md:col-span-3">
            @if($posts->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    @foreach($posts as $post)
                    <article class="space-y-2">
                        @if($post->featured_image)
                        <img src="{{ asset('storage/' . $post->featured_image) }}" 
                             class="w-full h-56 object-cover" 
                             alt="{{ $post->title }}">
                        @else
                        <div class="w-full h-56 bg-gray-200 flex items-center justify-center">
                            <span class="text-gray-400">No Image</span>
                        </div>
                        @endif
                        
                        <div class="text-xs text-gray-500">
                            {{ $post->author_name }} · 
                            {{ $post->published_at->format('d M Y') }} · 
                            <span class="text-brand-purple">{{ $post->category->name }}</span>
                        </div>
                        
                        <h2 class="text-lg font-semibold">
                            <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-brand-purple">
                                {{ $post->title }}
                            </a>
                        </h2>
                        
                        <p class="text-sm text-gray-600">{{ $post->excerpt }}</p>
                        
                        <div class="flex items-center justify-between">
                            <a href="{{ route('blog.show', $post->slug) }}" 
                               class="text-sm font-medium hover:text-brand-purple">
                                Read post →
                            </a>
                            @if($post->reading_time)
                            <span class="text-xs text-gray-400">{{ $post->reading_time }} min read</span>
                            @endif
                        </div>

                        @php
                            // Ensure tags are always treated as an array
                            $tagsArray = is_array($post->tags) ? $post->tags : explode(',', $post->tags);
                        @endphp

                        @if(!empty($tagsArray) && count($tagsArray) > 0)
                            <div class="flex flex-wrap gap-1 mt-2">
                                @foreach(array_slice($tagsArray, 0, 3) as $tag)
                                    <a href="{{ route('blog.tag', trim($tag)) }}"
                                    class="text-xs px-2 py-1 bg-gray-100 hover:bg-brand-purple hover:text-white transition-colors">
                                        {{ trim($tag) }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if($posts->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $posts->links() }}
                </div>
                @endif
            @else
                <!-- No Posts Message -->
                <div class="col-span-full text-center py-16">
                    <div class="max-w-md mx-auto">
                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                        </svg>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Oh no! No posts yet</h3>
                        <p class="text-gray-500">We're in the kitchen spicing things up! Our chefs are cooking up some amazing content. Check back later for delicious culinary insights and recipes.</p>
                        <div class="mt-6">
                            <a href="{{ url('/') }}" 
                               class="inline-block px-6 py-3 bg-brand-purple text-white font-medium hover:bg-purple-600 transition-colors">
                                Return to Homepage
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

    <script>

        //FOR BLOG HERO SCROLL

        // Function to handle scroll indicator click
        function scrollToNext() {
            const contentSection = document.getElementById('content');
            if (contentSection) {
                contentSection.scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start' 
                });
            }
        }

        // Optional: Hide scroll indicator when user starts scrolling
        let scrollTimeout;
        window.addEventListener('scroll', function() {
            const scrollIndicator = document.querySelector('.scroll-indicator');
            if (scrollIndicator && window.scrollY > 50) {
                scrollIndicator.style.opacity = '0.3';
                
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(() => {
                    scrollIndicator.style.opacity = '1';
                }, 2000);
            }
        });



        function toggleFilter() {
            const filter = document.getElementById('mobileFilter');
            filter.classList.toggle('hidden');
        }
        
    </script>

    @endsection