<!---------resources/views/partials/comment.blade.php--------->

<!-- Toast Notification Container -->
<div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

<!-- Comment {{ $comment->id }} -->
<div class="border-b border-gray-200 pb-6" data-comment-id="{{ $comment->id }}">
    <div class="flex items-start space-x-4">
        <div class="w-10 h-10 {{ $comment->isFromAdmin() ? 'bg-blue-500 text-white' : 'bg-gray-300 text-gray-700' }} flex items-center justify-center text-sm font-semibold">
            {{ strtoupper(substr($comment->clean_author_name, 0, 2)) }}
        </div>
        <div class="flex-1">
            <div class="flex items-center space-x-3 mb-2">
                <h5 class="font-semibold text-gray-900">{{ $comment->display_name }}</h5>
                <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                @if($comment->status === 'pending')
                    <span class="text-xs px-2 py-1 bg-yellow-100 text-yellow-800 rounded">Pending</span>
                @endif
            </div>
            <div class="text-gray-700 mb-3 {{ $comment->isFromAdmin() ? 'bg-blue-50 p-3 rounded-lg border-l-4 border-blue-400' : '' }}">
                {{ $comment->content }}
            </div>
            <div class="flex items-center space-x-4 text-sm">
                <button onclick="toggleCommentLike({{ $comment->id }})" class="flex items-center space-x-1 text-gray-500 hover:text-brand-purple">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5"></path>
                    </svg>
                    <span id="comment-likes-{{ $comment->id }}">0</span>
                </button>
                <button onclick="showReplyForm({{ $comment->id }})" class="text-gray-500 hover:text-brand-purple">Reply</button>
            </div>

            <!-- Reply Form (Initially Hidden) -->
            <div id="reply-form-{{ $comment->id }}" class="mt-4 hidden">
                <form onsubmit="submitReply(event, {{ $comment->id }})" class="space-y-3">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                    <input type="hidden" name="blog_post_id" value="{{ $comment->blog_post_id }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <input type="text" name="author_name" placeholder="Your Name" required class="px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple text-sm">
                        <input type="email" name="author_email" placeholder="Your Email" required class="px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple text-sm">
                    </div>
                    <textarea name="content" rows="3" placeholder="Your reply..." required class="w-full px-3 py-2 border border-gray-300 focus:outline-none focus:border-brand-purple resize-vertical text-sm"></textarea>
                    <div class="flex items-center space-x-3">
                        <button type="submit" class="reply-submit-btn px-4 py-2 bg-brand-purple text-white text-sm font-medium hover:bg-brand-red transition-colors flex items-center space-x-2">
                            <span class="btn-text">Post Reply</span>
                            <div class="loading-spinner hidden">
                                <svg class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </div>
                        </button>
                        <button type="button" onclick="hideReplyForm({{ $comment->id }})" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm hover:bg-gray-50 transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>

            <!-- Replies -->
            @if($comment->replies && $comment->replies->count() > 0)
                <div class="mt-4 space-y-4">
                    @foreach($comment->replies as $reply)
                        <div class="ml-6 pl-4 border-l-2 border-gray-200">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 {{ $reply->isFromAdmin() ? 'bg-blue-500 text-white' : 'bg-gray-300 text-gray-700' }} flex items-center justify-center text-xs font-semibold">
                                    {{ strtoupper(substr($reply->clean_author_name, 0, 2)) }}
                                </div>
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h6 class="font-semibold text-gray-900 text-sm">{{ $reply->display_name }}</h6>
                                        <span class="text-xs text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                                    </div>
                                    <div class="text-gray-700 text-sm {{ $reply->isFromAdmin() ? 'bg-blue-50 p-3 rounded-lg border-l-4 border-blue-400' : '' }}">
                                        {{ $reply->content }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Toast notification function
function showToast(message, type = 'success') {
    const toastContainer = document.getElementById('toast-container');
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
    
    toastContainer.appendChild(toast);
    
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

function toggleCommentLike(commentId) {
    const likeCount = document.getElementById(`comment-likes-${commentId}`);
    const currentCount = parseInt(likeCount.textContent);
    likeCount.textContent = currentCount + 1;
    
    // Send AJAX request to update like count
    fetch(`/blog/comments/${commentId}/like`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    });
}

function showReplyForm(commentId) {
    const form = document.getElementById(`reply-form-${commentId}`);
    form.classList.remove('hidden');
}

function hideReplyForm(commentId) {
    const form = document.getElementById(`reply-form-${commentId}`);
    form.classList.add('hidden');
    form.querySelector('form').reset();
}

function submitReply(event, commentId) {
    event.preventDefault();
    
    const form = event.target;
    const submitBtn = form.querySelector('.reply-submit-btn');
    const btnText = submitBtn.querySelector('.btn-text');
    const loadingSpinner = submitBtn.querySelector('.loading-spinner');
    const formData = new FormData(form);
    
    // Disable button and show loading
    submitBtn.disabled = true;
    submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
    btnText.textContent = 'Posting...';
    loadingSpinner.classList.remove('hidden');
    
    fetch('{{ route("blog.comments.store") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Reply submitted successfully! It will appear after moderation.', 'success');
            hideReplyForm(commentId);
            // Update comment count if needed
            updateCommentCount();
        } else {
            showToast('Error submitting reply. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error submitting reply. Please try again.', 'error');
    })
    .finally(() => {
        // Re-enable button and hide loading
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-75', 'cursor-not-allowed');
        btnText.textContent = 'Post Reply';
        loadingSpinner.classList.add('hidden');
    });
}

// Function to update comment count
function updateCommentCount() {
    const commentCountElement = document.querySelector('.text-2xl.font-playfair.font-semibold.text-gray-900');
    if (commentCountElement) {
        const currentText = commentCountElement.textContent;
        const match = currentText.match(/Comments \((\d+)\)/);
        if (match) {
            const newCount = parseInt(match[1]) + 1;
            commentCountElement.textContent = `Comments (${newCount})`;
        }
    }
}
</script>