@extends('layouts.app')

@section('title', 'El Royalithos | E-Learning')
@section('content')

   <!------------RESOURCES/VIEWS/ONLINE/E-LEARNING-DETAILS.BLADE.PHP--------------------->
<body class="bg-gray-50 font-inter">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <!-- Course Header Section -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Side - Course Info -->
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4 font-poppins">
                        {{ $course->title }}
                    </h1>
                    
                    <!-- Rating -->
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400 mr-2">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= floor($course->rating) ? 'fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 20 20">
                                    <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                </svg>
                            @endfor
                        </div>
                        <span class="text-sm text-gray-600">({{ $course->rating_count }} {{ Str::plural('rating', $course->rating_count) }})</span>
                    </div>
                    
                    <!-- Instructor -->
                    <div class="flex items-center mb-6">
                        @if($course->instructor_avatar)
                            <img src="{{ asset('storage/' . $course->instructor_avatar) }}" alt="{{ $course->instructor_name }}" class="w-8 h-8 rounded-full mr-3">
                        @else
                            <div class="w-8 h-8 bg-gray-300 rounded-full mr-3 flex items-center justify-center">
                                <span class="text-xs text-gray-600">{{ substr($course->instructor_name, 0, 1) }}</span>
                            </div>
                        @endif
                        <span class="text-gray-700">{{ $course->instructor_name }}</span>
                    </div>
                    
                    <!-- Course Description -->
                    <div class="mb-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-3">
                            {{ $course->description }}
                        </h2>
                        
                        <div id="description-content">
                            @if($course->extended_description)
                                <div id="hidden-description" class="collapsed">
                                    <div class="text-gray-600 space-y-4">
                                        {!! $course->extended_description !!}
                                    </div>
                                </div>
                                
                                <button onclick="toggleDescription()" id="description-toggle" class="text-brand-purple hover:text-brand-red font-medium text-sm flex items-center mt-3">
                                    Show More Details
                                    <svg id="description-arrow" class="w-4 h-4 ml-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Course Image and Price -->
                <div class="flex flex-col items-center">
                    <div class="w-full max-w-sm mb-6">
                        @if($course->course_image)
                            <img src="{{ asset('storage/' . $course->course_image) }}" 
                                 alt="{{ $course->title }}" 
                                 class="w-full h-auto rounded-lg shadow-sm border">
                        @else
                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='300' viewBox='0 0 400 300'%3E%3Crect width='400' height='300' fill='%23f3f4f6'/%3E%3Ctext x='200' y='150' font-family='Arial' font-size='16' fill='%236b7280' text-anchor='middle'%3ECourse Image Placeholder%3C/text%3E%3C/svg%3E" 
                                 alt="{{ $course->title }}" 
                                 class="w-full h-auto rounded-lg shadow-sm border">
                        @endif
                    </div>
                    
                    <!-- Price and Buy Button -->
                    <div class="text-center">
                        <div class="text-3xl font-bold text-gray-900 mb-1">
                            {{ $course->currency_symbol }} {{ number_format($course->display_price ?? $course->price, 2) }}
                        </div>
                        @if(isset($course->display_original_price) && $course->display_original_price > ($course->display_price ?? $course->price))
                            <div class="text-sm text-gray-500 mb-4 line-through">
                                {{ $course->original_currency_symbol ?? $course->currency_symbol }} {{ number_format($course->display_original_price, 2) }}
                            </div>
                        @elseif($course->original_price && $course->original_price > $course->price)
                            <div class="text-sm text-gray-500 mb-4 line-through">
                                {{ $course->original_currency_symbol ?? $course->currency_symbol }} {{ number_format($course->original_price, 2) }}
                            </div>
                        @endif
                        
                        @auth
                            @if(!$userHasPurchased)
                                <button onclick="openPurchaseModal()" class="bg-brand-purple hover:bg-brand-red text-white font-semibold py-3 px-8 rounded-lg transition-colors duration-200">
                                    Buy now
                                </button>
                            @else
                                <a href="{{ route('e-courses.learn', $course->slug) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-8 rounded-lg transition-colors duration-200">
                                    Continue Learning
                                </a>
                            @endif
                        @else
                            <!-- Allow guests to purchase directly -->
                            <button onclick="openPurchaseModal()" class="bg-brand-purple hover:bg-brand-red text-white font-semibold py-3 px-8 rounded-lg transition-colors duration-200">
                                Buy now
                            </button>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Course Content Section -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Course Content</h2>
            
            <div class="space-y-6">
                @forelse($course->modules as $index => $module)
                    <div class="border border-gray-200 rounded-lg">
                        <div class="flex items-center justify-between p-4 cursor-pointer hover:bg-gray-50" onclick="toggleModule('module-{{ $module->id }}')">
                            <div class="flex items-center">
                                <span class="text-lg font-semibold text-gray-800 mr-4">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div>
                                    <h3 class="font-semibold text-gray-800">{{ $module->title }}</h3>
                                    <p class="text-sm text-gray-500">
                                        {{ $module->total_duration ? gmdate('H:i:s', $module->total_duration) : 'Duration not set' }}
                                    </p>
                                </div>
                            </div>
                            <svg id="arrow-{{ $module->id }}" class="w-5 h-5 text-gray-400 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        
                        <!-- Expanded content -->
                        <div id="module-{{ $module->id }}" class="collapsed border-t border-gray-200 bg-gray-50">
                            <div class="p-4 space-y-4">
                                @forelse($module->videos as $video)
                                    <div class="flex items-center py-2">
                                        <svg class="w-5 h-5 text-brand-purple mr-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M6.5 5.5v9l7-4.5-7-4.5z" />
                                        </svg>
                                        <span class="text-sm text-gray-700 flex-1">{{ $video->title }}</span>
                                        <span class="text-xs text-gray-500">
                                            {{ $video->duration ? gmdate('i:s', $video->duration) : '0:00' }}
                                        </span>
                                        @if($video->is_preview)
                                            <span class="ml-2 px-2 py-1 bg-green-100 text-green-800 text-xs rounded">Preview</span>
                                        @endif
                                    </div>
                                    @if(!$loop->last)
                                        <div class="border-t border-gray-200"></div>
                                    @endif
                                @empty
                                    <p class="text-sm text-gray-500">No videos available for this module.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-8">No course modules available yet.</p>
                @endforelse
            </div>
        </div>
        
        <!-- Customer Reviews Section -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900 font-playfair">Customer Reviews</h2>
                @auth
                    @if($userHasPurchased && !$userHasReviewed)
                        <button onclick="openReviewModal()" class="bg-brand-purple hover:bg-brand-red text-white font-semibold py-2 px-4 rounded-lg transition-colors duration-200">
                            Write Review
                        </button>
                    @endif
                @endauth
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Side - Overall Rating -->
                <div>
                    <div class="text-6xl font-bold text-gray-900 mb-2">{{ number_format($course->rating, 2) }}</div>
                    <div class="flex text-yellow-400 mb-4">
                        @for ($i = 1; $i <= 5; $i++)
                            <svg class="w-6 h-6 {{ $i <= floor($course->rating) ? 'fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 20 20">
                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-gray-600 mb-6">Reviews ({{ $reviews->count() }})</p>
                    
                    <!-- Rating Breakdown -->
                    <div class="space-y-3">
                        @for ($star = 5; $star >= 1; $star--)
                            @php
                                $starCount = $reviews->where('rating', $star)->count();
                                $percentage = $reviews->count() > 0 ? ($starCount / $reviews->count()) * 100 : 0;
                            @endphp
                            <div class="flex items-center">
                                <span class="text-sm text-gray-600 w-3">{{ $star }}</span>
                                <div class="flex-1 mx-3">
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-brand-purple h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                                <span class="text-sm text-gray-600">{{ number_format($percentage, 2) }}%</span>
                            </div>
                        @endfor
                    </div>
                </div>
                
                <!-- Right Side - Individual Reviews -->
                <div class="space-y-6">
                    @forelse($reviews->take(5) as $review)
                        <div class="border-b border-gray-200 pb-6 {{ $loop->last ? 'border-b-0' : '' }}">
                            <div class="flex items-center mb-3">
                                <div class="w-10 h-10 bg-brand-purple rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                    {{ strtoupper(substr($review->user->name ?? 'Anonymous', 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-800">{{ $review->user->name ?? 'Anonymous User' }}</h4>
                                    <div class="flex text-yellow-400 text-sm">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'fill-current' : 'text-gray-300 fill-current' }}" viewBox="0 0 20 20">
                                                <path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm leading-relaxed">
                                {{ $review->review }}
                            </p>
                            <p class="text-xs text-gray-400 mt-2">{{ $review->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500 text-center py-8">No reviews yet. Be the first to review this course!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Review Modal (Hidden by default) -->
    @auth
        @if($userHasPurchased && !$userHasReviewed)
            <div id="reviewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
                <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Write a Review</h3>
                        <button onclick="closeReviewModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <form action="{{ route('e-courses.review', $course->slug) }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                            <div class="flex space-x-1">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" class="star-rating text-gray-300 hover:text-yellow-400 text-2xl" data-rating="{{ $i }}">★</button>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="rating" required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Review</label>
                            <textarea name="review" class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-purple" rows="4" placeholder="Share your experience with this course..." required></textarea>
                        </div>
                        
                        <div class="flex space-x-3">
                            <button type="button" onclick="closeReviewModal()" class="flex-1 py-2 px-4 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" class="flex-1 py-2 px-4 bg-brand-purple text-white rounded-lg hover:bg-brand-red">
                                Submit Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endauth

    <!-- Purchase Modal (Available for both authenticated and guest users) -->
<div id="purchaseModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-lg mx-4 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-semibold text-gray-800">Complete Your Purchase</h3>
            <button onclick="closePurchaseModal()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <!-- Course Info Section -->
        <div class="flex items-start mb-6 pb-6 border-b border-gray-200">
            <div class="w-20 h-16 flex-shrink-0 mr-4">
                @if($course->course_image)
                    <img src="{{ asset('storage/' . $course->course_image) }}" 
                        alt="{{ $course->title }}" 
                        class="w-full h-full object-cover rounded-lg shadow-sm border">
                @else
                    <div class="w-full h-full bg-gray-200 rounded-lg flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                @endif
            </div>
            <div class="flex-1">
                <h4 class="font-semibold text-gray-800 text-lg mb-1">{{ $course->title }}</h4>
                <p class="text-sm text-gray-600 mb-2">by {{ $course->instructor_name }}</p>
                <div class="text-xl font-bold text-brand-purple">
                    {{ $course->currency_symbol }} {{ number_format($course->display_price ?? $course->price, 2) }}
                </div>
                @if(isset($course->display_original_price) && $course->display_original_price > ($course->display_price ?? $course->price))
                    <div class="text-sm text-gray-500 line-through">
                        {{ $course->original_currency_symbol ?? $course->currency_symbol }} {{ number_format($course->display_original_price, 2) }}
                    </div>
                @elseif($course->original_price && $course->original_price > $course->price)
                    <div class="text-sm text-gray-500 line-through">
                        {{ $course->original_currency_symbol ?? $course->currency_symbol }} {{ number_format($course->original_price, 2) }}
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Checkout Form -->
        <form action="{{ route('e-courses.purchase', $course->slug) }}" method="POST" id="purchaseForm">
    @csrf
    <div class="space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
            <input type="text" name="full_name" required 
                   class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent" 
                   placeholder="Enter your full name" 
                   value="{{ auth()->check() ? auth()->user()->name : '' }}">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
            <input type="email" name="email" required 
                   class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent" 
                   placeholder="Enter your email address" 
                   value="{{ auth()->check() ? auth()->user()->email : '' }}">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
            <input type="tel" name="phone" 
                   class="w-full p-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-purple focus:border-transparent" 
                   placeholder="Enter your phone number" 
                   value="{{ auth()->check() ? auth()->user()->phone : '' }}">
        </div>

        @guest
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-start">
                <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <div class="text-sm text-blue-800">
                    <p class="font-medium mb-1">Account Creation</p>
                    <p>After successful payment, we'll create an account for you and send login credentials to your email.</p>
                </div>
            </div>
        </div>
        @endguest
    </div>

    <div class="flex space-x-3 mt-6">
        <button type="button" onclick="closePurchaseModal()" 
                class="flex-1 py-3 px-4 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-semibold transition-colors duration-200">
            Cancel
        </button>
        <button type="submit" id="payNowBtn" 
                class="flex-1 py-3 px-4 bg-brand-purple text-white rounded-lg hover:bg-brand-red font-semibold transition-all duration-200">
            Pay Now
        </button>
    </div>
</form>

    </div>
</div>

</body>
    <script>
        
            // Description toggle functionality
            function toggleDescription() {
            const hiddenDescription = document.getElementById('hidden-description');
            const toggleButton = document.getElementById('description-toggle');
            
            if (hiddenDescription.classList.contains('collapsed')) {
                hiddenDescription.classList.remove('collapsed');
                hiddenDescription.classList.add('expanded');
                toggleButton.innerHTML = 'Show Less Details <svg id="description-arrow" class="w-4 h-4 ml-2 transition-transform rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>';
            } else {
                hiddenDescription.classList.remove('expanded');
                hiddenDescription.classList.add('collapsed');
                toggleButton.innerHTML = 'Show More Details <svg id="description-arrow" class="w-4 h-4 ml-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>';
            }
        }

        // Module toggle functionality
        function toggleModule(moduleId) {
            const module = document.getElementById(moduleId);
            const arrowId = 'arrow-' + moduleId.split('-')[1];
            const arrow = document.getElementById(arrowId);
            
            if (module.classList.contains('collapsed')) {
                module.classList.remove('collapsed');
                module.classList.add('expanded');
                arrow.classList.add('rotate-180');
            } else {
                module.classList.remove('expanded');
                module.classList.add('collapsed');
                arrow.classList.remove('rotate-180');
            }
        }

        // Review modal functionality
        function openReviewModal() {
            const modal = document.getElementById('reviewModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeReviewModal() {
            const modal = document.getElementById('reviewModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        // Purchase modal functionality
        function openPurchaseModal() {
            const modal = document.getElementById('purchaseModal');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
                
                // Check if user is logged in and has complete profile
                const emailInput = document.querySelector('input[name="email"]');
                const nameInput = document.querySelector('input[name="full_name"]');
                
                const isLoggedIn = emailInput && emailInput.value !== '';
                const hasName = nameInput && nameInput.value !== '';
                const hasEmail = emailInput && emailInput.value !== '';
                
                if (isLoggedIn && hasName && hasEmail) {
                    // Show confirmation instead of form for logged-in users
                    showQuickCheckout();
                }
            }
        }

        function showQuickCheckout() {
            const modal = document.getElementById('purchaseModal');
            const modalContent = modal.querySelector('.bg-white');
            
            const userName = document.querySelector('input[name="full_name"]').value;
            const userEmail = document.querySelector('input[name="email"]').value;
            const userPhone = document.querySelector('input[name="phone"]').value || '';
            
            // Get the original form's action and token
            const originalForm = document.getElementById('purchaseForm');
            const formAction = originalForm.action;
            const csrfToken = document.querySelector('input[name="_token"]').value;
            
            modalContent.innerHTML = `
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-semibold text-gray-900">Confirm Purchase</h3>
                        <button type="button" onclick="closePurchaseModal()" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    
                    <div class="space-y-4 mb-6">
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <h4 class="font-medium text-gray-900 mb-2">Purchase Details</h4>
                            <div class="text-sm text-gray-600 space-y-1">
                                <p><span class="font-medium">Name:</span> ${userName}</p>
                                <p><span class="font-medium">Email:</span> ${userEmail}</p>
                                ${userPhone ? `<p><span class="font-medium">Phone:</span> ${userPhone}</p>` : ''}
                            </div>
                        </div>
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-blue-500 mt-0.5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="text-sm text-blue-800">
                                    <p>You'll be redirected to Paystack to complete your payment securely.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="button" onclick="showEditForm()" 
                                class="flex-1 py-3 px-4 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-semibold transition-colors duration-200">
                            Edit Details
                        </button>
                        <button type="button" onclick="proceedWithPurchase()" id="quickPayBtn"
                                class="flex-1 py-3 px-4 bg-brand-purple text-white rounded-lg hover:bg-brand-red font-semibold transition-all duration-200">
                            Proceed to Payment
                        </button>
                    </div>
                    
                    <!-- Hidden form for submission -->
                    <form id="hiddenPurchaseForm" action="${formAction}" method="POST" style="display: none;">
                        <input type="hidden" name="_token" value="${csrfToken}">
                        <input type="hidden" name="full_name" value="${userName}">
                        <input type="hidden" name="email" value="${userEmail}">
                        <input type="hidden" name="phone" value="${userPhone}">
                    </form>
                </div>
            `;
        }

        function showEditForm() {
            // Reload the original modal content
            closePurchaseModal();
            setTimeout(() => {
                openPurchaseModal();
            }, 100);
        }

        function proceedWithPurchase() {
            const quickPayBtn = document.getElementById('quickPayBtn');
            const hiddenForm = document.getElementById('hiddenPurchaseForm');
            
            if (!hiddenForm) {
                console.error('Hidden form not found');
                return;
            }
            
            // Show loading state
            quickPayBtn.disabled = true;
            quickPayBtn.style.opacity = '0.6';
            quickPayBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
            `;
            
            // Submit the hidden form
            hiddenForm.submit();
        }

        function closePurchaseModal() {
            const modal = document.getElementById('purchaseModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = 'auto';
                
                // Reset pay button
                resetPayButton();
            }
        }

        function resetPayButton() {
            const payNowBtn = document.getElementById('payNowBtn');
            if (payNowBtn) {
                payNowBtn.disabled = false;
                payNowBtn.style.opacity = '1';
                payNowBtn.innerHTML = 'Pay Now';
            }
        }

        // FIXED: Handle form submission properly
        document.addEventListener('DOMContentLoaded', function() {
            const purchaseForm = document.getElementById('purchaseForm');
            const payNowBtn = document.getElementById('payNowBtn');
            
            if (purchaseForm && payNowBtn) {
                // Remove any existing event listeners to prevent conflicts
                const newForm = purchaseForm.cloneNode(true);
                purchaseForm.parentNode.replaceChild(newForm, purchaseForm);
                
                // Add single event listener to the new form
                newForm.addEventListener('submit', function(e) {
                    // Find the submit button in the new form
                    const submitBtn = newForm.querySelector('#payNowBtn');
                    
                    if (submitBtn) {
                        // Show loading state
                        submitBtn.disabled = true;
                        submitBtn.style.opacity = '0.6';
                        submitBtn.innerHTML = `
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Processing...
                        `;
                    }
                    
                    // Let the form submit naturally - don't prevent default
                    // The form will handle the redirect to Paystack
                });
            }
            
            // Close modal when clicking outside
            const purchaseModal = document.getElementById('purchaseModal');
            if (purchaseModal) {
                purchaseModal.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closePurchaseModal();
                    }
                });
            }
            
            // Handle escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closePurchaseModal();
                    closeReviewModal();
                }
            });
        });

        // Star rating functionality
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.star-rating');
            let currentRating = 0;
            
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    currentRating = parseInt(this.getAttribute('data-rating'));
                    document.getElementById('rating').value = currentRating;
                    updateStars(currentRating);
                });
                
                star.addEventListener('mouseenter', function() {
                    const hoverRating = parseInt(this.getAttribute('data-rating'));
                    updateStars(hoverRating);
                });
            });
            
            // Reset stars on mouse leave
            const starContainer = document.querySelector('.star-rating')?.parentElement;
            if (starContainer) {
                starContainer.addEventListener('mouseleave', function() {
                    updateStars(currentRating);
                });
            }
            
            function updateStars(rating) {
                stars.forEach((star, index) => {
                    if (index < rating) {
                        star.classList.remove('text-gray-300');
                        star.classList.add('text-yellow-400');
                    } else {
                        star.classList.remove('text-yellow-400');
                        star.classList.add('text-gray-300');
                    }
                });
            }
        });

        // Close review modal when clicking outside
        const reviewModal = document.getElementById('reviewModal');
        if (reviewModal) {
            reviewModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeReviewModal();
                }
            });
        }
    </script>

    <script>
        // Add this script to your page to debug form submission issues
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('purchaseForm');
    const payNowBtn = document.getElementById('payNowBtn');
    
    if (form && payNowBtn) {
        console.log('Form and button found');
        
        // Add form submission event listener
        form.addEventListener('submit', function(e) {
            console.log('Form submission started');
            console.log('Form data:', new FormData(form));
            console.log('Form action:', form.action);
            console.log('Form method:', form.method);
            
            // Disable the button and show processing
            payNowBtn.disabled = true;
            payNowBtn.innerHTML = 'Processing...';
            
            // Log form data
            const formData = new FormData(form);
            for (let [key, value] of formData.entries()) {
                console.log(key, value);
            }
        });
        
        // Add button click event listener
        payNowBtn.addEventListener('click', function(e) {
            console.log('Pay Now button clicked');
            console.log('Button type:', payNowBtn.type);
            console.log('Form valid:', form.checkValidity());
            
            // Check if form is valid
            if (!form.checkValidity()) {
                console.log('Form validation failed');
                form.reportValidity();
                return false;
            }
        });
        
        // Check for any other event listeners that might be interfering
        console.log('Checking for conflicting event listeners...');
        
        // Monitor for any JavaScript errors
        window.addEventListener('error', function(e) {
            console.error('JavaScript error detected:', e.error);
        });
        
        // Monitor for unhandled promise rejections
        window.addEventListener('unhandledrejection', function(e) {
            console.error('Unhandled promise rejection:', e.reason);
        });
    } else {
        console.error('Form or button not found');
        console.log('Form element:', form);
        console.log('Button element:', payNowBtn);
    }
});

// Additional debugging function to check form state
function debugFormState() {
    const form = document.getElementById('purchaseForm');
    const payNowBtn = document.getElementById('payNowBtn');
    
    console.log('=== FORM DEBUG INFO ===');
    console.log('Form element:', form);
    console.log('Form action:', form?.action);
    console.log('Form method:', form?.method);
    console.log('Button element:', payNowBtn);
    console.log('Button disabled:', payNowBtn?.disabled);
    console.log('Button type:', payNowBtn?.type);
    
    if (form) {
        const formData = new FormData(form);
        console.log('Form data:');
        for (let [key, value] of formData.entries()) {
            console.log(`  ${key}: ${value}`);
        }
    }
    
    // Check for CSRF token
    const csrfToken = document.querySelector('input[name="_token"]');
    console.log('CSRF token present:', !!csrfToken);
    console.log('CSRF token value:', csrfToken?.value);
    
    console.log('=== END DEBUG INFO ===');
}

// Call this function in browser console to debug
// debugFormState();
    </script>

@endsection