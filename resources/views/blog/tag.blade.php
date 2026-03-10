@extends('layouts.app')

@section('title', 'Posts tagged with "' . $tag . '" - Blog')
@section('meta_description', 'Browse articles tagged with "' . $tag . '" and discover related content.')

@section('content')
<section class="py-10">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Tag Header -->
        <div class="mb-8">
            <nav class="text-sm text-gray-500 mb-4">
                <a href="{{ url('/') }}" class="hover:text-brand-purple">Home</a>
                <span class="mx-2">›</span>
                <a href="{{ route('blog.index') }}" class="hover:text-brand-purple">Blog</a>
                <span class="mx-2">›</span>
                <span class="text-brand-purple">{{ $tag }}</span>
            </nav>
            
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Posts tagged with "{{ $tag }}"</h1>
            <p class="text-lg text-gray-600">Discover articles and insights related to {{ $tag }}</p>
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

                <!-- Related Tags -->
                @if($relatedTags && $relatedTags->count() > 0)
                <div class="text-sm font-semibold text-gray-600">Related Tags</div>
                <div class="flex flex-wrap gap-2">
                    @foreach($relatedTags as $relatedTag)
                    <a href="{{ route('blog.tag', $relatedTag) }}" 
                       class="inline-block text-xs px-3 py-1 bg-gray-100 hover:bg-brand-purple hover:text-white transition-colors">
                        {{ $relatedTag }}
                    </a>
                    @endforeach
                </div>
                @endif

                <!-- Current Tag -->
                <div class="border-t pt-4">
                    <div class="text-sm font-semibold text-gray-600 mb-2">Current Tag</div>
                    <span class="inline-block text-xs px-3 py-1 bg-brand-purple text-white">
                        {{ $tag }}
                    </span>
                </div>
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
                                {{ $post->published_at->format('d M Y') }} ·
                                @if($post->category)
                                    <a href="{{ route('blog.category', $post->category->slug) }}" class="hover:text-brand-purple">
                                        {{ $post->category->name }}
                                    </a>
                                @endif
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
                                    @foreach(array_slice($tagsArray, 0, 3) as $postTag)
                                        @php $trimmedTag = trim($postTag); @endphp
                                        <a href="{{ route('blog.tag', $trimmedTag) }}"
                                           class="text-xs px-2 py-1 transition-colors {{ $trimmedTag === $tag ? 'bg-brand-purple text-white' : 'bg-gray-100 hover:bg-brand-purple hover:text-white' }}">
                                            {{ $trimmedTag }}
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
                        {{ $posts->appends(['tag' => $tag])->links() }}
                    </div>
                    @endif
                @else
                    <!-- No Posts Message -->
                    <div class="text-center py-16">
                        <div class="max-w-md mx-auto">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            <h3 class="text-xl font-semibold text-gray-600 mb-2">No posts tagged with "{{ $tag }}" yet</h3>
                            <p class="text-gray-500">We're working on creating content for this topic. Check back soon or explore other tags!</p>
                            <div class="mt-6 space-y-3">
                                <div>
                                    <a href="{{ route('blog.index') }}" 
                                       class="inline-block px-6 py-3 bg-brand-purple text-white font-medium hover:bg-purple-600 transition-colors">
                                        Browse All Posts
                                    </a>
                                </div>
                                @if($relatedTags && $relatedTags->count() > 0)
                                <div>
                                    <p class="text-sm text-gray-600 mb-2">Or try these related tags:</p>
                                    <div class="flex flex-wrap gap-2 justify-center">
                                        @foreach($relatedTags->take(5) as $relatedTag)
                                        <a href="{{ route('blog.tag', $relatedTag) }}" 
                                           class="text-xs px-3 py-1 bg-gray-100 hover:bg-brand-purple hover:text-white transition-colors">
                                            {{ $relatedTag }}
                                        </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif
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