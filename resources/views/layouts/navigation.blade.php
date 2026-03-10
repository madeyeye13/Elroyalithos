    <header class="bg-white sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">

                <!-- Logo with Company Name -->
                <!-- Logo with Company Name -->
                <a href="/">
                    <div class="flex-shrink-0 flex items-center">
                        <img 
                            src="{{ asset('image/logo (1).webp') }}" 
                            alt="El Royalithos Logo" 
                            class="h-12 md:h-10 w-auto transition-all duration-300"
                            fetchpriority="high"
                            decoding="async"
                        >
                        <div class="sm:block">
                            <h3 class="text-lg md:text-xl font-playfair font-bold text-gray-800">EL Royalithos</h3>
                            <p class="text-xs md:text-sm text-gray-600">Catering Institute</p>
                        </div>
                    </div>
                </a>


                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="/" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">Home</a>
                    <a href="/about" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">About</a>
                    
                    <!-- Dropdown for Course -->
                    <div class="relative group">
                        <button class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium flex items-center group">
                            Course
                            <svg xmlns="http://www.w3.org/2000/svg" class="ml-1 w-6 h-6 transition-transform duration-300 group-hover:rotate-180" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"/>
                            </svg>
                        </button>

                        <div class="absolute top-full left-0 mt-2 w-48 bg-white border border-gray-200 rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                            <a href="/academy/" class="block px-4 py-3 text-gray-700 hover:text-brand-purple hover:bg-gray-50 transition-colors duration-300">Academy</a>
                            <a href="/e-learning" class="block px-4 py-3 text-gray-700 hover:text-brand-purple hover:bg-gray-50 transition-colors duration-300">Online Training</a>
                            <a href="/general-courses" class="block px-4 py-3 text-gray-700 hover:text-brand-purple hover:bg-gray-50 transition-colors duration-300">General Course</a>
                            <a href="/tuition-fee" class="block px-4 py-3 text-gray-700 hover:text-brand-purple hover:bg-gray-50 transition-colors duration-300">Tuition Fee</a>
                        </div>
                    </div>

                    <a href="/gallery" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">Gallery</a>
                    
                    <a href="/blog" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">Blogs</a>
                    <a href="/contact" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">Contact</a>
                </nav>

                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-4">
                    <a href="/academy"><button class="bg-gradient-brand text-white px-6 py-2 hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium whitespace-nowrap">
                        Start Your Culinary Journey
                    </button></a>
                    
                    @auth
                        <!-- Show logout button when user is authenticated -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="border-2 border-brand-purple brand-purple px-6 py-2 hover:bg-brand-purple hover:text-white transition-all duration-300 font-medium whitespace-nowrap">
                                Logout
                            </button>
                        </form>
                    @else
                        <!-- Show login button when user is not authenticated -->
                        <a href="{{ route('login') }}">
                            <button class="border-2 border-brand-purple brand-purple px-6 py-2 hover:bg-brand-purple hover:text-white transition-all duration-300 font-medium whitespace-nowrap">
                                E-Learning Login
                            </button>
                        </a>
                    @endauth
                </div>

                <!-- Tablet Navigation (md:flex lg:hidden) -->
                <div class="hidden md:flex lg:hidden items-center space-x-6">
                    <nav class="flex items-center space-x-6">
                        <a href="/" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">Home</a>
                        <a href="/about" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">About</a>
                        
                        <!-- Dropdown for Course -->
                        <div class="relative group">
                            <button class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium flex items-center group">
                                Course
                                <svg xmlns="http://www.w3.org/2000/svg" class="ml-1 w-4 h-4 transition-transform duration-300 group-hover:rotate-180" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"/>
                                </svg>
                            </button>

                            <div class="absolute top-full left-0 mt-2 w-40 bg-white border border-gray-200 rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                                <a href="/academy/" class="block px-3 py-2 text-sm text-gray-700 hover:text-brand-purple hover:bg-gray-50 transition-colors duration-300">Academy</a>
                                <a href="/e-learning" class="block px-3 py-2 text-sm text-gray-700 hover:text-brand-purple hover:bg-gray-50 transition-colors duration-300">Online Training</a>
                                <a href="/general-courses" class="block px-3 py-2 text-sm text-gray-700 hover:text-brand-purple hover:bg-gray-50 transition-colors duration-300">General Course</a>
                                <a href="/tuition-fee" class="block px-3 py-2 text-sm text-gray-700 hover:text-brand-purple hover:bg-gray-50 transition-colors duration-300">Tuition Fee</a>
                            </div>
                        </div>

                        <a href="/gallery" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">Gallery</a>
                        
                        <a href="/blog" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">Blogs</a>
                        <a href="/contact" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium">Contact</a>
                    </nav>
                    
                    <a href="/academy"><button class="bg-gradient-brand text-white px-4 py-2 hover:bg-gradient-brand-reverse transition-all duration-300 transform hover:scale-105 font-medium text-sm">
                        Join Now
                    </button></a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-brand-purple transition-colors duration-300 p-2" aria-label="Open mobile menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M3 4H21V6H3V4ZM3 11H21V13H3V11ZM3 18H21V20H3V18Z"/>
                        </svg>
                    </button>

                </div>
            </div>

            <!-- Mobile Navigation Menu -->
            <div id="mobile-menu" class="md:hidden overflow-hidden transition-all duration-300 max-h-0">
                <div class="py-4 space-y-4 border-t border-gray-200">
                    <a href="/" class="block text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium py-2">Home</a>
                    <a href="/about" class="block text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium py-2">About</a>
                    
                    <!-- Mobile Course Dropdown -->
                    <div>
                        <button id="mobile-course-button" class="flex items-center justify-between w-full text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium py-2" aria-label="Open dropdown">
                            Course
                            <svg id="mobile-course-icon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"/>
                            </svg>
                        </button>

                        <div id="mobile-course-menu" class="ml-4 mt-2 space-y-2 overflow-hidden transition-all duration-300 max-h-0">
                            <a href="/academy/" class="block text-gray-600 hover:text-brand-purple transition-colors duration-300 py-1">Academy</a>
                            <a href="/e-learning" class="block text-gray-600 hover:text-brand-purple transition-colors duration-300 py-1">Online Training</a>
                            <a href="/general-courses" class="block text-gray-600 hover:text-brand-purple transition-colors duration-300 py-1">General Course</a>
                            <a href="/tuition-fee" class="block text-gray-600 hover:text-brand-purple transition-colors duration-300 py-1">Tuition Fee</a>
                        </div>
                    </div>

                    <a href="/gallery" class="block text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium py-2">Gallery</a>
                    
                    <a href="/blog" class="block text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium py-2">Blogs</a>
                    <a href="/contact" class="block text-gray-700 hover:text-brand-purple transition-colors duration-300 font-medium py-2">Contact</a>
                    
                    <!-- Mobile Buttons -->
                    <div class="pt-4 space-y-3">
                        <a href="/academy"><button class="w-full bg-gradient-brand text-white px-6 py-3 hover:bg-gradient-brand-reverse transition-all duration-300 font-medium">
                            Start Your Culinary Journey
                        </button></a>
                        
                        @auth
                            <!-- Show logout button when user is authenticated -->
                            <form method="POST" action="{{ route('logout') }}" class="inline w-full">
                                @csrf
                                <button type="submit" class="w-full border-2 border-brand-purple brand-purple px-6 py-3 hover:bg-brand-purple hover:text-white transition-all duration-300 font-medium">
                                    Logout
                                </button>
                            </form>
                        @else
                            <!-- Show login button when user is not authenticated -->
                            <a href="{{ route('login') }}" class="block w-full">
                                <button class="w-full border-2 border-brand-purple brand-purple px-6 py-3 hover:bg-brand-purple hover:text-white transition-all duration-300 font-medium">
                                    E-Learning Login
                                </button>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>


    <script>
        // Mobile menu toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuIcon = mobileMenuButton.querySelector('svg');
        
        mobileMenuButton.addEventListener('click', () => {
            const isOpen = mobileMenu.style.maxHeight && mobileMenu.style.maxHeight !== '0px';
            
            if (isOpen) {
                mobileMenu.style.maxHeight = '0px';
                // Change to menu icon
                mobileMenuIcon.innerHTML = '<path d="M3 4H21V6H3V4ZM3 11H21V13H3V11ZM3 18H21V20H3V18Z"/>';
            } else {
                mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
                // Change to close icon
                mobileMenuIcon.innerHTML = '<path d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z"/>';
            }
        });
        
        // Mobile course dropdown
        const mobileCourseButton = document.getElementById('mobile-course-button');
        const mobileCourseMenu = document.getElementById('mobile-course-menu');
        const mobileCourseIcon = document.getElementById('mobile-course-icon');
        
        mobileCourseButton.addEventListener('click', () => {
            const isOpen = mobileCourseMenu.style.maxHeight && mobileCourseMenu.style.maxHeight !== '0px';
            
            if (isOpen) {
                mobileCourseMenu.style.maxHeight = '0px';
                mobileCourseIcon.style.transform = 'rotate(0deg)';
            } else {
                mobileCourseMenu.style.maxHeight = mobileCourseMenu.scrollHeight + 'px';
                mobileCourseIcon.style.transform = 'rotate(180deg)';
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('header')) {
                mobileMenu.style.maxHeight = '0px';
                // Reset to menu icon
                mobileMenuIcon.innerHTML = '<path d="M3 4H21V6H3V4ZM3 11H21V13H3V11ZM3 18H21V20H3V18Z"/>';
                mobileCourseMenu.style.maxHeight = '0px';
                mobileCourseIcon.style.transform = 'rotate(0deg)';
            }
        });
    </script>