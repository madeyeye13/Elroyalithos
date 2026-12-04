

    <footer class="bg-brand-purple text-white">
        <div class="px-4 py-12 tab:px-8 lg:px-16">
            <div class="grid grid-cols-1 gap-8 tab:grid-cols-2 lg:grid-cols-4">
                
                <!-- Logo & Company Info -->
                <div class="lg:col-span-1">
                    <div class="flex items-center mb-6">
                        <div>
                            <h3 class="text-xl font-playfair font-bold text-white">EL Royalithos</h3>
                            <p class="text-sm text-white/80">Catering Institute</p>
                        </div>
                    </div>
                    <p class="text-white/90 text-sm leading-relaxed">
                        Elevating culinary excellence through professional training and authentic experiences. Join our community of passionate food enthusiasts.
                    </p>
                </div>

                <!-- Newsletter Subscription In My Footer -->
                <div class="lg:col-span-1">
                    <h4 class="text-lg font-semibold mb-4 text-white">Subscribe to Newsletter</h4>
                    <div class="bg-white/10 backdrop-blur-sm rounded-lg p-4 mb-4">
                        <p class="text-white/90 text-sm mb-4">Get the latest recipes, tips, and culinary insights delivered to your inbox.</p>
                        
                        <!-- Success/Error Message -->
                        <div id="newsletter-message" class="hidden mb-4 p-3 rounded-md text-sm"></div>
                        
                        <!-- Newsletter Form -->
                        <form id="newsletter-form" class="space-y-3">
                            @csrf
                            {{-- Spam trap: hidden from people, bots fill it in --}}
                            <div aria-hidden="true" style="position:absolute;left:-10000px;top:auto;width:1px;height:1px;overflow:hidden;">
                                <label for="newsletter-website">Website</label>
                                <input type="text" name="website" id="newsletter-website" tabindex="-1" autocomplete="off">
                            </div>
                            <input 
                                type="email" 
                                name="email"
                                id="newsletter-email"
                                placeholder="Enter your email address"
                                class="newsletter-input w-full px-4 py-3 bg-white text-gray-800 rounded-md text-sm border-2 border-transparent transition-all duration-200 focus:outline-none focus:border-red-500"
                                required
                            >
                            <button 
                                type="submit" 
                                id="newsletter-submit"
                                class="w-full bg-brand-red hover:bg-red-600 text-white font-medium py-3 px-4 rounded-md transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                            >
                                <span id="submit-text">Subscribe Now</span>
                                <span id="submit-loading" class="hidden">
                                    <svg class="animate-spin -ml-1 mr-3 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Subscribing...
                                </span>
                            </button>
                        </form>
                        <p class="text-white/70 text-xs mt-3">* You can unsubscribe anytime</p>
                    </div>
                </div>

                <!-- Slide-in Notification -->
                <div id="slide-notification" class="fixed top-4 right-0 z-50 transform translate-x-full transition-transform duration-300 ease-in-out">
                    <div class="bg-green-500 text-white px-6 py-3 rounded-l-lg shadow-lg flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span id="notification-text">Thanks for subscribing!</span>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-white">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="/about" class="text-white/80 hover:text-white transition-colors duration-200 text-sm">About</a></li>
                        <li><a href="/blog" class="text-white/80 hover:text-white transition-colors duration-200 text-sm">Blogs</a></li>
                        <li><a href="/about" class="text-white/80 hover:text-white transition-colors duration-200 text-sm">Instructors</a></li>
                        <li><a href="/contact" class="text-white/80 hover:text-white transition-colors duration-200 text-sm">Contact</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 text-white">Services</h4>
                    <ul class="space-y-3">
                        <li><a href="/academy/" class="text-white/80 hover:text-white transition-colors duration-200 text-sm">Academy</a></li>
                        <li><a href="/e-learning" class="text-white/80 hover:text-white transition-colors duration-200 text-sm">Online Training</a></li>
                        <li><a href="{{ route('terms') }}" class="text-white/80 hover:text-white transition-colors duration-200 text-sm">Terms & Conditions</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-white/80 hover:text-white transition-colors duration-200 text-sm">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>

            <!-- Social Media & Follow Us -->
            <div class="mt-8 pt-8 border-t border-white/20">
                <div class="flex flex-col tab:flex-row tab:items-center tab:justify-between gap-6">
                    <div>
                        <h4 class="text-lg font-semibold mb-4 text-white">Follow Us</h4>
                        <div class="flex space-x-4">
                            <!-- Facebook -->
                            <a href="https://web.facebook.com/ElRoyalithosCateringSchool/mentions/?_rdc=1&_rdr#" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors duration-200" aria-label="Connect with us on Facebook">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                            </a>
                            <!-- Instagram -->
                            <a href="https://www.instagram.com/elroyalithoscateringinstitute/?hl=en" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors duration-200" aria-label="Connect with us on Instagram">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                            <!-- TikTok -->
                            <a href="https://www.tiktok.com/@elroyalithoscateringsch" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors duration-200" aria-label="Connect with us on TikTok">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                                </svg>
                            </a>
                            <!-- Google -->
                            <a href="https://maps.app.goo.gl/ZgdNLr4ng7ZmZkRy8" class="w-10 h-10 bg-white/10 rounded-lg flex items-center justify-center hover:bg-white/20 transition-colors duration-200" aria-label="Check us on Google Map">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    
                    <div class="text-center tab:text-right">
                        <p class="text-white/70 text-sm">
                          © 2025 El Royalithos Catering Institute. All rights reserved.
                            <br>
                            Developed by <a href="https://wa.link/azqw8r" class="underline text-white/70 hover:text-white" target="_blank">Bezalel Concept</a>.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const formLoadedAt = Date.now(); // real visitors take a few seconds before submitting
            const form = document.getElementById('newsletter-form');
            const emailInput = document.getElementById('newsletter-email');
            const submitBtn = document.getElementById('newsletter-submit');
            const submitText = document.getElementById('submit-text');
            const submitLoading = document.getElementById('submit-loading');
            const messageDiv = document.getElementById('newsletter-message');
            const slideNotification = document.getElementById('slide-notification');
            
            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const email = emailInput.value.trim();
                if (!email) return;
                
                // Show loading state
                submitBtn.disabled = true;
                submitText.classList.add('hidden');
                submitLoading.classList.remove('hidden');
                
                // Hide any previous messages
                messageDiv.classList.add('hidden');
                
                try {
                    const response = await fetch('{{ route("newsletter.subscribe") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') || '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            email: email,
                            website: (document.getElementById('newsletter-website') || {}).value || '',
                            elapsed: Date.now() - formLoadedAt
                        })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        // Show slide-in notification
                        showSlideNotification('Check your email to confirm ✉️');
                        
                        // Reset form
                        emailInput.value = '';
                        
                        // Show success message
                        showMessage(data.message, 'success');
                    } else {
                        // Show error message
                        showMessage(data.message || 'An error occurred. Please try again.', 'error');
                    }
                } catch (error) {
                    console.error('Newsletter subscription error:', error);
                    showMessage('An error occurred. Please try again later.', 'error');
                } finally {
                    // Reset button state
                    submitBtn.disabled = false;
                    submitText.classList.remove('hidden');
                    submitLoading.classList.add('hidden');
                }
            });
            
            function showMessage(message, type) {
                messageDiv.textContent = message;
                messageDiv.className = `mb-4 p-3 rounded-md text-sm ${type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-100 text-red-800 border border-red-200'}`;
                messageDiv.classList.remove('hidden');
                
                // Auto-hide after 5 seconds
                setTimeout(() => {
                    messageDiv.classList.add('hidden');
                }, 5000);
            }
            
            function showSlideNotification(message) {
                const notificationText = document.getElementById('notification-text');
                notificationText.textContent = message;
                
                // Slide in
                slideNotification.classList.remove('translate-x-full');
                slideNotification.classList.add('translate-x-0');
                
                // Slide out after 3 seconds
                setTimeout(() => {
                    slideNotification.classList.add('translate-x-full');
                    slideNotification.classList.remove('translate-x-0');
                }, 3000);
            }
        });
    </script>