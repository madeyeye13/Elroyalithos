@extends('layouts.app')

@section('title', $category->name . ' - Blog')
@section('meta_description', $category->description ?? 'Browse ' . $category->name . ' articles and insights.')

@section('content')
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Category Header -->
        <div class="mb-8">
            <nav class="text-sm text-gray-500 mb-4">
                <a href="{{ url('/') }}" class="hover:text-brand-purple">Home</a>
                <span class="mx-2">›</span>
                <a href="{{ route('blog.index') }}" class="hover:text-brand-purple">Blog</a>
                <span class="mx-2">›</span>
                <span class="text-brand-purple">{{ $category->name }}</span>
            </nav>
            
            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $category->name }}</h1>
            @if($category->description)
                <p class="text-lg text-gray-600">{{ $category->description }}</p>
            @endif
            <p class="text-sm text-gray-500 mt-2">{{ $posts->total() }} {{ Str::plural('post', $posts->total()) }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Sidebar for Desktop -->
            <aside class="hidden md:block md:col-span-1 space-y-4">
                <!-- Back to All Posts -->
                <div>
                    <a href="{{ route('blog.index') }}" 
                       class="inline-flex items-center gap-2 text-sm font-medium text-brand-purple hover:text-purple-600">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                        </svg>
                        All Posts
                    </a>
                </div>

                <!-- Other Categories -->
                @if($categories->count() > 0)
                <div class="text-sm font-semibold text-gray-600">Other Categories</div>
                <ul class="space-y-2 text-sm">
                    @foreach($categories as $cat)
                    <li>
                        <a href="{{ route('blog.category', $cat->slug) }}" 
                           class="block py-1 px-2 hover:text-brand-purple">
                            {{ $cat->name }}
                            @if($cat->published_posts_count > 0)
                                <span class="text-xs text-gray-400">({{ $cat->published_posts_count }})</span>
                            @endif
                        </a>
                    </li>
                    @endforeach
                </ul>
                @endif
            </aside>

            <!-- Mobile Back Button -->
            <div class="block md:hidden mb-6">
                <a href="{{ route('blog.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 border text-sm font-medium text-white bg-brand-purple hover:bg-purple-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to All Posts
                </a>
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
                                {{ $post->published_at->format('d M Y') }}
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
                    <div class="text-center py-16">
                        <div class="max-w-md mx-auto">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-600 mb-2">No posts in {{ $category->name }} yet</h3>
                            <p class="text-gray-500">We're working on creating amazing content for this category. Check back soon!</p>
                            <div class="mt-6">
                                <a href="{{ route('blog.index') }}" 
                                   class="inline-block px-6 py-3 bg-brand-purple text-white font-medium hover:bg-purple-600 transition-colors">
                                    Browse All Posts
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<script>
    // Mobile filter toggle function (if needed)
    function toggleFilter() {
        const filter = document.getElementById('mobileFilter');
        if (filter) {
            filter.classList.toggle('hidden');
        }
    }
</script>
@endsection