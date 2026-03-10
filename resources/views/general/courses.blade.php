@extends('layouts.app')

@section('title', 'El Royalithos | General Course')
@section('content')

<style>

    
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


    /*-------------HERO IMAGE--------------*/

    .hero-bg {
            background-image: url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=1920&h=1080&fit=crop&crop=center');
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



    
    .instructor-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
    }
    
    @media (min-width: 768px) {
        .instructor-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
    
    @media (min-width: 1024px) {
        .instructor-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }
    
    .faq-item {
        transition: all 0.3s ease;
    }
    
    .faq-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    
    .faq-content.active {
        max-height: 500px;
    }
    
    .rotate-180 {
        transform: rotate(180deg);
    }


    /*------------course display------------*/


    .course-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }
        
        @media (min-width: 768px) {
            .course-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        @media (min-width: 1024px) {
            .course-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }
        
        .course-card {
            transition: transform 0.3s ease;
            overflow: hidden;
        }
        
        .course-card:hover {
            transform: translateY(-5px);
        }
        
        .course-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }


        /*-------------GENERAL COURSE DISPLAY--------*/

        .modal-overlay {
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal-enter {
            animation: modalEnter 0.3s ease-out;
        }

        @keyframes modalEnter {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .course-card {
            transition: all 0.3s ease;
        }

        .course-card:hover {
            transform: translateY(-5px);
        }

        .hidden-courses {
            display: none;
        }

        .show-courses {
            display: block;
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notification-slide {
            min-width: 300px;
            max-width: 400px;
        }





</style>


<section class="relative hero-bg flex items-center justify-center">
        <!-- Dark Overlay -->
        <div class="absolute inset-0 hero-overlay"></div>
        
        <!-- Hero Content -->
        <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-4xl mx-auto">
            <!-- Breadcrumb -->
            <nav class="mb-8 animate-slide-in">
                <ol class="flex items-center justify-center space-x-2 text-sm text-white/80">
                    <li>
                        <a href="#" class="hover:text-white transition-colors duration-300">Home</a>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 mx-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-white font-medium">General Course</span>
                    </li>
                </ol>
            </nav>

            <!-- Main Title -->
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-playfair font-bold text-white mb-6 animate-fade-in-up">
                General Course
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

           
        </div>

        
    </section>


    <!------------------GENERAL COURSE SECTION (RESOURCES/VIEWS/ONLINE/E-LEARNING.BLADE.PHP)---------------------->

        @if($courses->count() > 0)
        <div class="container mx-auto px-4 py-8">
            <div class="text-center mb-12">
                <h1 class="text-4xl font-bold font-playfair text-gradient-brand mb-4">Culinary Mastery Courses</h1>
                <p class="text-gray-600 text-lg font-poppins">Master the art of cooking with our expert-led culinary courses</p>
            </div>

            <!-- Course Grid -->
            <div id="courseGrid" class="grid grid-cols-1 min-[728px]:grid-cols-3 min-[1024px]:grid-cols-4 gap-6 mb-8">
                @foreach($courses as $index => $course)
                <div class="course-card bg-white p-6 hover:shadow-lg transition-all duration-300 {{ $index >= 4 ? 'hidden-courses' : '' }}">
                    <div class="mb-4">
                        <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=400&h=250&fit=crop' }}" 
                            alt="{{ $course->title }}" 
                            class="w-full h-48 object-cover rounded-lg">
                    </div>
                    <h3 class="text-xl font-semibold font-playfair brand-purple mb-2">{{ $course->title }}</h3>
                    <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($course->description, 100) }}</p>
                    
                    @if($course->price > 0)
                    <div class="mb-3">
                        <span class="text-lg font-bold text-green-600">${{ number_format($course->price, 2) }}</span>
                    </div>
                    @endif

                    <button onclick="openModal('{{ $course->title }}', {{ $course->id }})" 
                            class="w-full bg-gradient-brand text-white py-3 font-semibold hover:bg-gradient-brand-reverse transition-all duration-300">
                        Get Access
                    </button>
                </div>
                @endforeach
            </div>

            <!-- See More Button (only show if more than 4 courses) -->
            @if($courses->count() > 4)
            <div class="text-center">
                <button id="seeMoreBtn" onclick="showMoreCourses()" 
                        class="bg-white border-2 border-brand-purple brand-purple px-8 py-3 font-semibold hover:bg-brand-purple hover:text-white transition-all duration-300">
                    See More Courses
                </button>
            </div>
            @endif
        </div>

        <!-- Access Modal -->
        <div id="accessModal" class="fixed inset-0 modal-overlay z-50 flex items-center justify-center hidden">
            <div class="bg-white p-8 w-full max-w-md mx-4 modal-enter rounded-lg shadow-xl">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold font-playfair brand-purple">Get Access</h2>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-2xl">
                        <svg class="w-6 h-6" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/>
                        </svg>
                    </button>
                </div>
                
                <div class="mb-6">
                    <p class="text-gray-700 mb-2">You are a step away to gain access to the</p>
                    <p class="font-semibold brand-red text-lg" id="courseName"></p>
                    <p class="text-gray-600 mt-2">Please enter the access code</p>
                </div>

                <form id="accessForm">
                    @csrf
                    <input type="hidden" id="courseId" name="course_id">
                    
                    <div class="mb-4">
                        <label for="userName" class="block text-gray-700 font-medium mb-2">Name *</label>
                        <input type="text" id="userName" name="user_name" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded focus:border-brand-purple focus:outline-none transition-colors"
                            value="{{ Auth::user()->name ?? '' }}">
                    </div>

                    <div class="mb-4">
                        <label for="accessCode" class="block text-gray-700 font-medium mb-2">Access Code *</label>
                        <input type="text" id="accessCode" name="access_code" required 
                            class="w-full px-4 py-3 border border-gray-300 rounded focus:border-brand-purple focus:outline-none transition-colors">
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" id="rememberCode" name="remember_code" class="mr-2">
                            <span class="text-sm text-gray-700">Don't ask for code next time</span>
                        </label>
                    </div>

                    <button type="submit" id="submitBtn"
                            class="w-full bg-gradient-brand text-white py-3 font-semibold hover:bg-gradient-brand-reverse transition-all duration-300 mb-4 rounded">
                        <span id="submitText">Get In</span>
                        <div id="loadingSpinner" class="hidden">
                            <svg class="w-4 h-4 animate-spin" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                                <path d="M304 48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm0 416a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM48 304a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm464-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM142.9 437A48 48 0 1 0 75 369.1 48 48 0 1 0 142.9 437zm0-294.2A48 48 0 1 0 75 75a48 48 0 1 0 67.9 67.9zM369.1 437A48 48 0 1 0 437 369.1 48 48 0 1 0 369.1 437z"/>
                            </svg>
                            Processing...
                        </div>
                    </button>
                </form>

                <div class="text-center">
                    <a href="#" class="text-brand-purple hover:text-brand-red transition-colors text-sm">
                        Don't have access code? Request Now
                    </a>
                </div>
            </div>
        </div>

        <!-- Notification Container -->
        <div id="notificationContainer" class="fixed top-4 right-4 z-50"></div>

        @endif

        <script>
        let coursesShown = false;
        let currentCourseId = null;

        function openModal(courseName, courseId) {
            currentCourseId = courseId;
            document.getElementById('courseName').textContent = courseName;
            document.getElementById('courseId').value = courseId;
            document.getElementById('accessModal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            
            // Check for saved access code
            checkSavedCode(courseId);
        }

        function closeModal() {
            document.getElementById('accessModal').classList.add('hidden');
            document.body.style.overflow = 'auto';
            document.getElementById('accessForm').reset();
            hideLoading();
        }

        function checkSavedCode(courseId) {
            fetch(`/general-course/saved-code?course_id=${courseId}`, {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.has_saved_code) {
                    document.getElementById('accessCode').value = data.code;
                    document.getElementById('rememberCode').checked = true;
                }
            })
            .catch(error => console.log('No saved code found'));
        }

        function showLoading() {
            document.getElementById('submitText').classList.add('hidden');
            document.getElementById('loadingSpinner').classList.remove('hidden');
            document.getElementById('submitBtn').disabled = true;
        }

        function hideLoading() {
            document.getElementById('submitText').classList.remove('hidden');
            document.getElementById('loadingSpinner').classList.add('hidden');
            document.getElementById('submitBtn').disabled = false;
        }

        function showNotification(message, type = 'error') {
            const notification = document.createElement('div');
            notification.className = `notification-slide transform translate-x-full transition-transform duration-300 bg-white border-l-4 ${
                type === 'success' ? 'border-green-500' : 'border-red-500'
            } p-4 mb-4 shadow-lg rounded`;
            
            notification.innerHTML = `
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 ${type === 'success' ? 'text-green-500' : 'text-red-500'}" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">
                            <path d="${type === 'success' ? 'M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z' : 'M256 32c14.2 0 27.3 7.5 34.5 19.8l216 368c7.3 12.4 7.3 27.7 .2 40.1S486.3 480 472 480L40 480c-14.3 0-27.6-7.7-34.7-20.1s-7-27.8 .2-40.1l216-368C228.7 39.5 241.8 32 256 32zm0 128c-13.3 0-24 10.7-24 24l0 112c0 13.3 10.7 24 24 24s24-10.7 24-24l0-112c0-13.3-10.7-24-24-24zm32 224a32 32 0 1 0 -64 0 32 32 0 1 0 64 0z'}"/>
                        </svg>
                        <span class="text-gray-800">${message}</span>
                    </div>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-gray-500 hover:text-gray-700">
                        <svg class="w-4 h-4" fill="currentColor" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512">
                            <path d="M342.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192 210.7 86.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L146.7 256 41.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192 301.3 297.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.3 256 342.6 150.6z"/>
                        </svg>
                    </button>
                </div>
            `;
            
            document.getElementById('notificationContainer').appendChild(notification);
            
            // Slide in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (notification.parentElement) {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => notification.remove(), 300);
                }
            }, 5000);
        }

        // Form submission handler
        document.getElementById('accessForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            showLoading();
            
            const formData = new FormData(this);
            
            fetch('/general-course/verify-access', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                
                if (data.success) {
                    showNotification(data.message, 'success');
                    closeModal();
                    
                    // Redirect after a short delay
                    setTimeout(() => {
                        window.location.href = data.redirect_url;
                    }, 1500);
                } else {
                    if (data.type === 'max_users_reached') {
                        showNotification('Maximum users reached, please reach out to admin for new code');
                    } else {
                        showNotification(data.message);
                    }
                }
            })
            .catch(error => {
                hideLoading();
                console.error('Error:', error);
                showNotification('An error occurred. Please try again.');
            });
        });

        function showMoreCourses() {
            const hiddenCourses = document.querySelectorAll('.hidden-courses');
            const seeMoreBtn = document.getElementById('seeMoreBtn');
            
            if (!coursesShown) {
                hiddenCourses.forEach(course => {
                    course.classList.remove('hidden-courses');
                    course.classList.add('show-courses');
                });
                seeMoreBtn.textContent = 'Show Less';
                coursesShown = true;
            } else {
                hiddenCourses.forEach(course => {
                    course.classList.add('hidden-courses');
                    course.classList.remove('show-courses');
                });
                seeMoreBtn.textContent = 'See More Courses';
                coursesShown = false;
            }
        }

        // Close modal when clicking outside
        document.getElementById('accessModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !document.getElementById('accessModal').classList.contains('hidden')) {
                closeModal();
            }
        });
        </script>


@endsection