@extends('layouts.app')

@section('title', $post->meta_title ?: ($post->title . ' | El Royalithos'))
@section('content')

<style>
.prose a[href*="/storage/"] {
    pointer-events: none;
    text-decoration: none;
    color: inherit;
}

.prose .attachmentcaption {
    display: none;
}

.prose img {
    margin: 0 auto;
    display: block;
}

/* Pictures inside posts */
.prose figure { margin: 2rem 0; }
.prose figure img { width: 100%; height: auto; border-radius: 6px; }
.prose figcaption { text-align: center; font-size: 0.875rem; color: #6b7280; font-style: italic; margin-top: 0.6rem; }

/* Links and quotes inside posts */
.prose a:not([href*="/storage/"]) { color: #a22a72; text-decoration: underline; text-underline-offset: 2px; }
.prose a:not([href*="/storage/"]):hover { color: #e31f21; }
.prose blockquote { border-left: 4px solid #a22a72; background: rgba(162,42,114,.05); padding: 0.75rem 1.25rem; font-style: italic; color: #374151; }

/* End-of-post call to action */
.post-cta { margin: 3rem 0 1rem; padding: 2rem; background: linear-gradient(135deg, #a22a72, #e31f21); color: #fff; border-radius: 8px; text-align: center; }
.post-cta h3 { font-family: 'Playfair Display', serif; font-size: 1.6rem; line-height: 1.25; margin: 0 0 0.6rem; color: #fff; }
.post-cta p { margin: 0 auto 1.4rem; max-width: 34rem; opacity: .92; font-size: 0.95rem; }
.post-cta .post-cta-btns { display: flex; flex-wrap: wrap; gap: 0.75rem; justify-content: center; }
.post-cta a { display: inline-block; padding: 0.8rem 1.5rem; font-weight: 600; font-size: 0.8rem; letter-spacing: .08em; text-transform: uppercase; text-decoration: none; border: 2px solid #fff; }
.post-cta a.primary { background: #fff; color: #a22a72; }
.post-cta a.secondary { color: #fff; }
.post-cta a:hover { opacity: .9; }
</style>

<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 py-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <a href="{{ route('blog.index') }}" class="text-sm text-gray-600 hover:text-brand-purple">← Back to Blog</a>
            </div>
            <div class="text-lg font-playfair font-semibold text-gradient-brand">
                EL Royalithos Catering Institute
            </div>
        </div>
    </div>
</nav>

<!-- Main Content Blog Show -->
<article class="max-w-4xl mx-auto px-4 py-8">
    <!-- Header -->
    <header class="mb-8">
        <div class="text-sm text-gray-500 mb-2">
            <span class="brand-purple">{{ $post->category->name }}</span> • {{ $post->published_at->format('d M Y') }} • {{ $post->reading_time ?? 8 }} min read
        </div>
        <h1 class="text-3xl md:text-4xl lg:text-5xl font-playfair font-bold text-gray-900 mb-4">
            {{ $post->title }}
        </h1>
        <p class="text-lg text-gray-600 mb-6">
            {{ $post->excerpt }}
        </p>
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-4 text-sm text-gray-500">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-brand-purple text-white flex items-center justify-center text-xs font-semibold">
                        {{ strtoupper(substr($post->author_name, 0, 2)) }}
                    </div>
                    <span>By {{ $post->author_name }}</span>
                </div>
            </div>
            <!-- Social Sharing & Actions -->
            <div class="flex items-center space-x-4">
                <button onclick="toggleLike()" class="flex items-center space-x-1 text-gray-500 hover:text-brand-purple" id="likeButton">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                    </svg>
                    <span class="text-sm" id="likeCount">{{ $post->likes_count }}</span>
                </button>
                <button onclick="showShareModal()" class="flex items-center space-x-1 text-gray-500 hover:text-brand-purple">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                    </svg>
                    <span class="text-sm">Share</span>
                </button>
                <button onclick="toggleBookmark()" class="text-gray-500 hover:text-brand-purple" id="bookmarkButton">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                    </svg>
                </button>
            </div>
        </div>
        <!-- Post Stats -->
        <div class="flex items-center space-x-6 text-sm text-gray-500 border-b border-gray-200 pb-4">
            <span>{{ number_format($post->views_count) }} views</span>
            <span>{{ $post->comments_count }} comments</span>
            <span>Published {{ $post->published_at->diffForHumans() }}</span>
        </div>
    </header>

    <!-- Hero Image -->
    @if($post->featured_image)
    <div class="mb-8">
        <img src="{{ asset('storage/' . $post->featured_image) }}" 
             alt="{{ $post->title }}" 
             class="w-full h-96 object-cover">
        <p class="text-sm text-gray-500 mt-2 text-center italic">{{ $post->title }}</p>
    </div>
    @endif

    <!-- Blog Content -->
    <div class="prose text-gray-800 max-w-none">
        {!! $post->content !!}
    </div>

    <!-- Call to action (shown on every post) -->
    <aside class="post-cta" aria-label="Train with El Royalithos">
        <h3>Turn Your Passion Into a Profession</h3>
        <p>Hands-on culinary, pastry and cake training in Lagos, from 4-week short courses to our 9-month Professional Combination Chef Course.</p>
        <div class="post-cta-btns">
            <a href="{{ route('academy') }}" class="primary">Explore Our Courses</a>
            <a href="{{ route('consultation') }}" class="secondary">Book a Consultation</a>
        </div>
    </aside>

    <!-- Tags -->
    @php
    // Convert tags string (e.g., "food,events,catering") to an array
    $tags = is_array($post->tags) ? $post->tags : explode(',', $post->tags);
    @endphp

    @if(!empty($tags) && count($tags) > 0)
        <div class="mt-8 pt-6 border-t border-gray-200">
            <div class="flex flex-wrap gap-2">
                @foreach($tags as $tag)
                    <a href="{{ route('blog.tag', trim($tag)) }}"
                    class="text-xs px-3 py-1 bg-gray-100 text-gray-700 hover:bg-brand-purple hover:text-white transition-colors">
                    {{ trim($tag) }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Author Bio -->
    <div class="mt-12 p-6 bg-white border border-gray-200">
        <div class="flex items-start space-x-4">
            <div class="w-16 h-16 bg-brand-purple text-white flex items-center justify-center text-lg font-semibold">
                {{ strtoupper(substr($post->author_name, 0, 2)) }}
            </div>
            <div>
                <h3 class="text-lg font-semibold font-playfair text-gray-900">{{ $post->author_name }}</h3>
                <p class="text-brand-purple text-sm mb-2">Head Instructor, Culinary Techniques</p>
                @if($post->author_bio)
                <p class="text-gray-600 text-sm mb-3">
                    {{ $post->author_bio }}
                </p>
                @endif
                <div class="flex space-x-3 text-sm">
                    <a href="#" class="text-brand-purple hover:text-brand-red">View Profile</a>
                    <a href="{{ route('blog.index', ['author' => $post->author_id]) }}" class="text-brand-purple hover:text-brand-red">All Posts</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    @if($post->allows_comments)
    <div class="mt-12" id="comments-section">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-playfair font-semibold text-gray-900">Comments ({{ $post->comments_count }})</h3>
            <div class="flex items-center space-x-3 text-sm">
                <select id="commentSort" onchange="sortComments()" class="border border-gray-300 px-3 py-1 text-gray-700">
                    <option value="newest">Newest first</option>
                    <option value="oldest">Oldest first</option>
                </select>
            </div>
        </div>

        <!-- Comment Form -->
        <div class="mb-8 p-6 bg-gray-50 border border-gray-200">
            <h4 class="font-semibold text-gray-900 mb-4">Leave a Comment</h4>
            <form id="commentForm" class="space-y-4">
                @csrf
                <input type="hidden" name="blog_post_id" value="{{ $post->id }}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <input type="text" name="author_name" placeholder="Your Name" required class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple">
                    <input type="email" name="author_email" placeholder="Your Email" required class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple">
                </div>
                <input type="url" name="author_website" placeholder="Website (optional)" class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple">
                <textarea name="content" rows="4" placeholder="Your comment..." required class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple resize-vertical"></textarea>
                <div class="flex items-center justify-between">
                    <label class="flex items-center text-sm text-gray-600">
                        <input type="checkbox" name="save_info" class="mr-2">
                        Save my name and email for next time
                    </label>
                    <button type="submit" class="px-6 py-2 bg-brand-purple text-white font-medium hover:bg-brand-red transition-colors">
                        Post Comment
                    </button>
                </div>
            </form>
        </div>

        <!-- Comments List -->
        <div class="space-y-6" id="comments-list">
            @foreach($post->approvedComments as $comment)
                @include('partials.comment', ['comment' => $comment])
            @endforeach
        </div>

        @if($post->approvedComments->count() >= 10)
        <!-- Load More Comments -->
        <div class="text-center mt-8">
            <button onclick="loadMoreComments()" class="px-6 py-2 border border-gray-300 text-gray-700 hover:border-brand-purple hover:text-brand-purple transition-colors">
                Load More Comments
            </button>
        </div>
        @endif
    </div>
    @endif

    <!-- Related Posts -->
    @if($relatedPosts && $relatedPosts->count() > 0)
    <div class="mt-12">
        <h3 class="text-2xl font-playfair font-semibold text-gray-900 mb-6">Related Articles</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($relatedPosts->take(2) as $relatedPost)
            <div class="bg-white p-6 border border-gray-200">
                @if($relatedPost->featured_image)
                <img src="{{ asset('storage/' . $relatedPost->featured_image) }}"
                     alt="{{ $relatedPost->title }}" 
                     class="w-full h-32 object-cover mb-4">
                @endif
                <div class="text-xs text-gray-500 mb-2">
                    <span class="brand-purple">{{ $relatedPost->category->name }}</span> • {{ $relatedPost->published_at->format('d M Y') }}
                </div>
                <h4 class="font-semibold text-gray-900 mb-2">{{ $relatedPost->title }}</h4>
                <p class="text-sm text-gray-600 mb-3">{{ Str::limit($relatedPost->excerpt, 100) }}</p>
                <a href="{{ route('blog.show', $relatedPost->slug) }}" class="text-sm font-medium hover:text-brand-purple">Read post →</a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Call to Action -->
    <div class="mt-12 text-center p-8 bg-gradient-brand text-white">
        <h3 class="text-2xl font-playfair font-semibold mb-4">Ready to Master Your Knife Skills?</h3>
        <p class="mb-6">Join our hands-on knife skills workshop and learn from professional chefs.</p>
        <button class="px-6 py-3 bg-white text-gray-900 font-medium hover:bg-gray-100 transition-colors">
            Enroll Now
        </button>
    </div>
</article>

<!-- Share Modal -->
<div id="shareModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white rounded-lg p-6 max-w-md w-full">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Share this article</h3>
                <button onclick="hideShareModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="space-y-3">
                <button onclick="shareOn('facebook')" class="w-full flex items-center space-x-3 p-3 bg-blue-600 text-white rounded hover:bg-blue-700">
                    <span>📘</span>
                    <span>Share on Facebook</span>
                </button>
                <button onclick="shareOn('twitter')" class="w-full flex items-center space-x-3 p-3 bg-blue-400 text-white rounded hover:bg-blue-500">
                    <span>🐦</span>
                    <span>Share on Twitter</span>
                </button>
                <button onclick="shareOn('linkedin')" class="w-full flex items-center space-x-3 p-3 bg-blue-700 text-white rounded hover:bg-blue-800">
                    <span>💼</span>
                    <span>Share on LinkedIn</span>
                </button>
                <button onclick="copyLink()" class="w-full flex items-center space-x-3 p-3 bg-gray-600 text-white rounded hover:bg-gray-700">
                    <span>🔗</span>
                    <span>Copy Link</span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// State management
let isLiked = false;
let isBookmarked = false;
let commentsPage = 1;

// Toast notification function (ensure it's available globally)
function showToast(message, type = 'success') {
    const toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        // Create toast container if it doesn't exist
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed top-4 right-4 z-50 space-y-2';
        document.body.appendChild(container);
    }
    
    const toast = document.createElement('div');
    const bgColor = type === 'success' ? 'bg-green-500' : 'bg-red-500';
    
    toast.className = `${bgColor} text-white px-6 py-3 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out`;
    toast.innerHTML = `
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                ${type === 'success' 
                    ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>'
                    : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>'
                }
            </svg>
            <span>${message}</span>
        </div>
    `;
    
    const container = document.getElementById('toast-container');
    container.appendChild(toast);
    
    // Slide in
    setTimeout(() => {
        toast.classList.remove('translate-x-full');
        toast.classList.add('translate-x-0');
    }, 100);
    
    // Slide out and remove after 6 seconds
    setTimeout(() => {
        toast.classList.remove('translate-x-0');
        toast.classList.add('translate-x-full');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 6000);
}

// Like functionality
function toggleLike() {
    isLiked = !isLiked;
    const button = document.getElementById('likeButton');
    const count = document.getElementById('likeCount');
    
    if (isLiked) {
        button.classList.add('text-red-500');
        button.classList.remove('text-gray-500');
        count.textContent = parseInt(count.textContent) + 1;
    } else {
        button.classList.remove('text-red-500');
        button.classList.add('text-gray-500');
        count.textContent = parseInt(count.textContent) - 1;
    }
    
    // Send AJAX request to update like count
    fetch(`/blog/{{ $post->slug }}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ liked: isLiked })
    });
}

// Bookmark functionality
function toggleBookmark() {
    isBookmarked = !isBookmarked;
    const button = document.getElementById('bookmarkButton');
    
    if (isBookmarked) {
        button.innerHTML = `
            <svg class="w-4 h-4" fill="currentColor" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
            </svg>
        `;
        button.classList.add('text-brand-purple');
    } else {
        button.innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
            </svg>
        `;
        button.classList.remove('text-brand-purple');
    }
}

// Share modal functions
function showShareModal() {
    const modal = document.getElementById('shareModal');
    if (modal) {
        modal.classList.remove('hidden');
    }
}

function hideShareModal() {
    const modal = document.getElementById('shareModal');
    if (modal) {
        modal.classList.add('hidden');
    }
}

function shareOn(platform) {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent('{{ $post->title }}');
    const text = encodeURIComponent('{{ Str::limit($post->excerpt, 100) }}');
    
    let shareUrl = '';
    
    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
            break;
        case 'linkedin':
            shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}`;
            break;
    }
    
    if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
    
    hideShareModal();
}

function copyLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        showToast('Link copied to clipboard!', 'success');
        hideShareModal();
    });
}

// Comment functionality with improved loading states
document.addEventListener('DOMContentLoaded', function() {
    const commentForm = document.getElementById('commentForm');
    if (commentForm) {
        commentForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            const formData = new FormData(form);
            
            // Disable button and show loading state
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
            submitBtn.innerHTML = `
                <div class="flex items-center space-x-2">
                    <div class="animate-spin h-4 w-4 border-2 border-white border-t-transparent rounded-full"></div>
                    <span>Posting...</span>
                </div>
            `;
            
            fetch('/blog/comments', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('Comment submitted successfully! It will appear after moderation.', 'success');
                    form.reset();
                    // Update comment count
                    updateCommentCount();
                } else {
                    showToast('Error submitting comment. Please try again.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Error submitting comment. Please try again.', 'error');
            })
            .finally(() => {
                // Re-enable button and restore original state
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
                submitBtn.textContent = originalText;
            });
        });
    }
});

// Function to update comment count
function updateCommentCount() {
    const commentCountElement = document.querySelector('h3.text-2xl.font-playfair.font-semibold.text-gray-900');
    if (commentCountElement && commentCountElement.textContent.includes('Comments')) {
        const currentText = commentCountElement.textContent;
        const match = currentText.match(/Comments \((\d+)\)/);
        if (match) {
            const newCount = parseInt(match[1]) + 1;
            commentCountElement.textContent = `Comments (${newCount})`;
        }
    }
}

function sortComments() {
    const sortBy = document.getElementById('commentSort').value;
    // Implementation for sorting comments
    console.log('Sorting comments by:', sortBy);
}

function loadMoreComments() {
    commentsPage++;
    fetch(`/blog/{{ $post->slug }}/comments?page=${commentsPage}`)
        .then(response => response.json())
        .then(data => {
            const commentsList = document.getElementById('comments-list');
            commentsList.innerHTML += data.html;
        });
}

// Reading progress indicator
window.addEventListener('scroll', function() {
    const article = document.querySelector('article');
    if (article) {
        const scrolled = window.pageYOffset;
        const rate = scrolled / (article.offsetHeight - window.innerHeight);
        const progress = Math.min(Math.max(rate * 100, 0), 100);
        
        // You can add a progress bar here if needed
    }
});

// Close modal on outside click
document.addEventListener('click', function(e) {
    const shareModal = document.getElementById('shareModal');
    if (shareModal && e.target === shareModal) {
        hideShareModal();
    }
});
</script>


@endsection