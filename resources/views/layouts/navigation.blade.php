<style>
    /* ── Extra nav styles layered on top of Tailwind ── */

    /* Scroll shadow */
    .nav-scrolled {
        box-shadow: 0 2px 20px rgba(162, 42, 114, 0.08);
        border-bottom: 1px solid rgba(162, 42, 114, 0.12);
    }

    /* Animated underline on desktop links */
    .nav-link-item {
        position: relative;
        padding-bottom: 2px;
    }
    .nav-link-item::after {
        content: '';
        position: absolute;
        bottom: -2px; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(to right, #a22a72, #e31f21);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.25s ease;
    }
    .nav-link-item:hover::after,
    .nav-link-item.nav-active::after {
        transform: scaleX(1);
    }
    .nav-link-item:hover { color: #a22a72 !important; }
    .nav-link-item.nav-active { color: #a22a72 !important; }

    /* Consultation link — always brand purple, pulsing dot */
    .nav-consult-link {
        color: #a22a72 !important;
        font-weight: 600 !important;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .nav-consult-link::after {
        background: linear-gradient(to right, #a22a72, #e31f21) !important;
    }
    .nav-consult-dot {
        width: 7px; height: 7px;
        border-radius: 50%;
        background: #a22a72;
        display: inline-block;
        flex-shrink: 0;
        animation: navDotPulse 2s ease-in-out infinite;
    }
    @keyframes navDotPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50%       { opacity: 0.4; transform: scale(1.4); }
    }

    /* Dropdown improvements */
    .nav-dropdown-menu {
        border-radius: 0 !important;
        border: 1px solid rgba(162, 42, 114, 0.12) !important;
        box-shadow: 0 8px 32px rgba(162, 42, 114, 0.1) !important;
        padding: 4px 0 !important;
    }
    .nav-dropdown-item {
        border-left: 2px solid transparent;
        transition: all 0.2s ease !important;
        font-size: 13px !important;
    }
    .nav-dropdown-item:hover {
        border-left-color: #a22a72 !important;
        padding-left: 24px !important;
        color: #a22a72 !important;
        background-color: #fdf5f9 !important;
    }

    /* CTA button */
    .nav-cta-btn {
        background: linear-gradient(to right, #a22a72, #e31f21);
        color: white;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 10px 20px;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        transition: opacity 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    .nav-cta-btn:hover { opacity: 0.88; color: white; }

    .nav-outline-btn {
        border: 1.5px solid #a22a72;
        color: #a22a72;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 10px 20px;
        background: none;
        cursor: pointer;
        white-space: nowrap;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-block;
    }
    .nav-outline-btn:hover {
        background: #a22a72;
        color: white;
    }

    /* Mobile consultation link */
    .mobile-consult-link {
        color: #a22a72 !important;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Mobile full-width buttons */
    .mobile-cta-btn {
        width: 100%;
        background: linear-gradient(to right, #a22a72, #e31f21);
        color: white;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 14px 24px;
        border: none;
        cursor: pointer;
        text-align: center;
        display: block;
        text-decoration: none;
        transition: opacity 0.3s;
    }
    .mobile-cta-btn:hover { opacity: 0.88; color: white; }

    .mobile-outline-btn {
        width: 100%;
        border: 1.5px solid #a22a72;
        color: #a22a72;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 13px 24px;
        background: none;
        cursor: pointer;
        text-align: center;
        display: block;
        text-decoration: none;
        transition: all 0.3s;
    }
    .mobile-outline-btn:hover { background: #a22a72; color: white; }

    /* Small laptops / tablets in landscape (1024–1279px): the full desktop menu
       is wider than the screen, so tighten spacing to stop sideways scrolling. */
    @media (min-width: 1024px) and (max-width: 1279px) {
        nav[aria-label="Main navigation"] .nav-link-item { padding-left: 9px !important; padding-right: 9px !important; font-size: 13px; }
        .nav-outline-btn { padding: 9px 12px; letter-spacing: 0.04em; font-size: 11px; }
    }
</style>


<header class="bg-white sticky top-0 z-50 transition-all duration-300 border-b border-gray-100" id="mainHeader">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-[72px]">

            {{-- ── Logo ── --}}
            <a href="/" class="flex-shrink-0 flex items-center gap-3" aria-label="El Royalithos Home">
                <img
                    src="{{ asset('image/logo (1).webp') }}"
                    alt="El Royalithos Logo"
                    class="h-10 md:h-11 w-auto"
                    fetchpriority="high"
                    decoding="async"
                >
                <div>
                    <span class="block text-base md:text-lg font-bold text-gray-900" style="font-family:'Playfair Display',serif; line-height:1.15;">EL Royalithos</span>
                    <span class="block text-xs text-gray-500" style="font-family:'Inter',sans-serif; letter-spacing:.06em;">Catering Institute</span>
                </div>
            </a>


            {{-- ── Desktop Navigation ── --}}
            <nav class="hidden lg:flex items-center" aria-label="Main navigation">

                <a href="/" class="nav-link-item text-gray-600 hover:text-brand-purple transition-colors duration-200 font-medium text-sm px-4 h-[72px] flex items-center">Home</a>
                <a href="/about" class="nav-link-item text-gray-600 hover:text-brand-purple transition-colors duration-200 font-medium text-sm px-4 h-[72px] flex items-center">About</a>

                {{-- Course dropdown --}}
                <div class="relative group">
                    <button class="nav-link-item text-gray-600 hover:text-brand-purple transition-colors duration-200 font-medium text-sm px-4 h-[72px] flex items-center gap-1" aria-haspopup="true">
                        Courses
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform duration-300 group-hover:rotate-180 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"/>
                        </svg>
                    </button>
                    <div class="nav-dropdown-menu absolute top-full left-0 mt-0 w-52 bg-white opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-1 group-hover:translate-y-0">
                        <a href="/academy/"       class="nav-dropdown-item block px-5 py-3 text-gray-700">Academy</a>
                        <a href="/e-learning"     class="nav-dropdown-item block px-5 py-3 text-gray-700">Online Training</a>
                        <a href="/general-courses" class="nav-dropdown-item block px-5 py-3 text-gray-700">General Course</a>
                        <a href="/tuition-fee"    class="nav-dropdown-item block px-5 py-3 text-gray-700">Tuition Fee</a>
                    </div>
                </div>

                <a href="/gallery" class="nav-link-item text-gray-600 hover:text-brand-purple transition-colors duration-200 font-medium text-sm px-4 h-[72px] flex items-center">Gallery</a>
                <a href="/blog"    class="nav-link-item text-gray-600 hover:text-brand-purple transition-colors duration-200 font-medium text-sm px-4 h-[72px] flex items-center">Blog</a>
                <a href="/contact" class="nav-link-item text-gray-600 hover:text-brand-purple transition-colors duration-200 font-medium text-sm px-4 h-[72px] flex items-center">Contact</a>

                {{-- Consultation — highlighted ── --}}
                <a href="{{ route('consultation') }}" class="nav-link-item nav-consult-link text-sm px-4 h-[72px] flex items-center">
                    <span class="nav-consult-dot"></span>
                    Free Consultation
                </a>

            </nav>


            {{-- ── Desktop CTAs ── --}}
            <div class="hidden lg:flex items-center gap-3">
                <a href="/academy" class="nav-cta-btn">Apply Now</a>

                @auth
                    <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                        @csrf
                        <button type="submit" class="nav-outline-btn">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-outline-btn">E-Learning Login</a>
                @endauth
            </div>


            {{-- ── Tablet Navigation (md only) ── --}}
            <div class="hidden md:flex lg:hidden items-center gap-4">
                <nav class="flex items-center">
                    <a href="/" class="nav-link-item text-gray-600 text-sm font-medium px-3 h-16 flex items-center">Home</a>
                    <a href="/about" class="nav-link-item text-gray-600 text-sm font-medium px-3 h-16 flex items-center">About</a>

                    <div class="relative group">
                        <button class="nav-link-item text-gray-600 text-sm font-medium px-3 h-16 flex items-center gap-1">
                            Courses
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-180 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"/>
                            </svg>
                        </button>
                        <div class="nav-dropdown-menu absolute top-full left-0 mt-0 w-44 bg-white opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform translate-y-1 group-hover:translate-y-0">
                            <a href="/academy/"        class="nav-dropdown-item block px-4 py-2.5 text-gray-700 text-sm">Academy</a>
                            <a href="/e-learning"      class="nav-dropdown-item block px-4 py-2.5 text-gray-700 text-sm">Online Training</a>
                            <a href="/general-courses" class="nav-dropdown-item block px-4 py-2.5 text-gray-700 text-sm">General Course</a>
                            <a href="/tuition-fee"     class="nav-dropdown-item block px-4 py-2.5 text-gray-700 text-sm">Tuition Fee</a>
                        </div>
                    </div>

                    <a href="/gallery" class="nav-link-item text-gray-600 text-sm font-medium px-3 h-16 flex items-center">Gallery</a>
                    <a href="/blog"    class="nav-link-item text-gray-600 text-sm font-medium px-3 h-16 flex items-center">Blog</a>

                    <a href="{{ route('consultation') }}" class="nav-consult-link text-sm px-3 h-16 flex items-center">
                        <span class="nav-consult-dot"></span>
                        Consult
                    </a>
                </nav>

                <a href="/academy" class="nav-cta-btn" style="font-size:11px; padding:9px 16px;">Apply Now</a>
            </div>


            {{-- ── Mobile Hamburger ── --}}
            <button
                id="mobile-menu-button"
                class="md:hidden text-gray-600 hover:text-brand-purple transition-colors duration-200 p-2"
                aria-label="Open mobile menu"
                aria-expanded="false"
            >
                <svg id="mobile-menu-icon" xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 4H21V6H3V4ZM3 11H21V13H3V11ZM3 18H21V20H3V18Z"/>
                </svg>
            </button>

        </div>{{-- /.flex --}}


        {{-- ── Mobile Drawer ── --}}
        <div id="mobile-menu" class="md:hidden overflow-hidden transition-all duration-300 max-h-0">
            <div class="py-2 border-t border-gray-100 space-y-0">

                <a href="/"       class="block text-gray-700 font-medium py-3 px-1 border-b border-gray-50 hover:text-brand-purple hover:pl-3 transition-all duration-200">Home</a>
                <a href="/about"  class="block text-gray-700 font-medium py-3 px-1 border-b border-gray-50 hover:text-brand-purple hover:pl-3 transition-all duration-200">About</a>

                {{-- Mobile Courses Sub-menu --}}
                <div>
                    <button
                        id="mobile-course-button"
                        class="flex items-center justify-between w-full text-gray-700 font-medium py-3 px-1 border-b border-gray-50 hover:text-brand-purple transition-colors duration-200"
                        aria-label="Toggle Courses menu"
                    >
                        Courses
                        <svg id="mobile-course-icon" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-transform duration-300 flex-shrink-0" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M11.9999 13.1714L16.9497 8.22168L18.3639 9.63589L11.9999 15.9999L5.63599 9.63589L7.0502 8.22168L11.9999 13.1714Z"/>
                        </svg>
                    </button>
                    <div id="mobile-course-menu" class="overflow-hidden transition-all duration-300 max-h-0 bg-gray-50">
                        <a href="/academy/"        class="block py-2.5 px-6 text-sm text-gray-600 hover:text-brand-purple border-b border-gray-100 transition-colors">Academy</a>
                        <a href="/e-learning"      class="block py-2.5 px-6 text-sm text-gray-600 hover:text-brand-purple border-b border-gray-100 transition-colors">Online Training</a>
                        <a href="/general-courses" class="block py-2.5 px-6 text-sm text-gray-600 hover:text-brand-purple border-b border-gray-100 transition-colors">General Course</a>
                        <a href="/tuition-fee"     class="block py-2.5 px-6 text-sm text-gray-600 hover:text-brand-purple transition-colors">Tuition Fee</a>
                    </div>
                </div>

                <a href="/gallery" class="block text-gray-700 font-medium py-3 px-1 border-b border-gray-50 hover:text-brand-purple hover:pl-3 transition-all duration-200">Gallery</a>
                <a href="/blog"    class="block text-gray-700 font-medium py-3 px-1 border-b border-gray-50 hover:text-brand-purple hover:pl-3 transition-all duration-200">Blog</a>
                <a href="/contact" class="block text-gray-700 font-medium py-3 px-1 border-b border-gray-50 hover:text-brand-purple hover:pl-3 transition-all duration-200">Contact</a>

                {{-- Consultation — highlighted in mobile --}}
                <a href="{{ route('consultation') }}" class="mobile-consult-link py-3 px-1 border-b border-gray-50">
                    <span class="nav-consult-dot"></span>
                    Free Consultation
                </a>

                {{-- Mobile action buttons --}}
                <div class="pt-4 pb-2 space-y-3">
                    <a href="/academy" class="mobile-cta-btn">Start Your Culinary Journey</a>

                    @auth
                        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                            @csrf
                            <button type="submit" class="mobile-outline-btn">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="mobile-outline-btn">E-Learning Login</a>
                    @endauth
                </div>

            </div>
        </div>{{-- /#mobile-menu --}}

    </div>{{-- /.max-w --}}
</header>


<script>
(function () {

    /* ── Scroll shadow ── */
    var header = document.getElementById('mainHeader');
    window.addEventListener('scroll', function () {
        if (window.scrollY > 10) {
            header.classList.add('nav-scrolled');
        } else {
            header.classList.remove('nav-scrolled');
        }
    }, { passive: true });

    /* ── Mobile hamburger ── */
    var mobileMenuButton = document.getElementById('mobile-menu-button');
    var mobileMenu       = document.getElementById('mobile-menu');
    var mobileMenuIcon   = document.getElementById('mobile-menu-icon');

    var openIconPath  = '<path d="M3 4H21V6H3V4ZM3 11H21V13H3V11ZM3 18H21V20H3V18Z"/>';
    var closeIconPath = '<path d="M12 10.586l4.95-4.95 1.414 1.414-4.95 4.95 4.95 4.95-1.414 1.414-4.95-4.95-4.95 4.95-1.414-1.414 4.95-4.95-4.95-4.95L7.05 5.636z"/>';

    function isMobileOpen() {
        return mobileMenu.style.maxHeight && mobileMenu.style.maxHeight !== '0px';
    }

    mobileMenuButton.addEventListener('click', function () {
        if (isMobileOpen()) {
            mobileMenu.style.maxHeight = '0px';
            mobileMenuIcon.innerHTML = openIconPath;
            mobileMenuButton.setAttribute('aria-expanded', 'false');
        } else {
            mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
            mobileMenuIcon.innerHTML = closeIconPath;
            mobileMenuButton.setAttribute('aria-expanded', 'true');
        }
    });

    /* ── Mobile course sub-menu ── */
    var mobileCourseButton = document.getElementById('mobile-course-button');
    var mobileCourseMenu   = document.getElementById('mobile-course-menu');
    var mobileCourseIcon   = document.getElementById('mobile-course-icon');

    mobileCourseButton.addEventListener('click', function () {
        var isOpen = mobileCourseMenu.style.maxHeight && mobileCourseMenu.style.maxHeight !== '0px';

        if (isOpen) {
            mobileCourseMenu.style.maxHeight = '0px';
            mobileCourseIcon.style.transform = 'rotate(0deg)';
        } else {
            mobileCourseMenu.style.maxHeight = mobileCourseMenu.scrollHeight + 'px';
            mobileCourseIcon.style.transform = 'rotate(180deg)';
        }

        /* Recalculate parent drawer height */
        setTimeout(function () {
            if (isMobileOpen()) {
                mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
            }
        }, 310);
    });

    /* ── Close on outside click ── */
    document.addEventListener('click', function (e) {
        if (!e.target.closest('#mainHeader')) {
            mobileMenu.style.maxHeight = '0px';
            mobileMenuIcon.innerHTML = openIconPath;
            mobileMenuButton.setAttribute('aria-expanded', 'false');
            mobileCourseMenu.style.maxHeight = '0px';
            mobileCourseIcon.style.transform = 'rotate(0deg)';
        }
    });

    /* ── Active page highlight ── */
    var currentPath = window.location.pathname;
    document.querySelectorAll('.nav-link-item').forEach(function (el) {
        var href = el.getAttribute('href');
        if (!href) return;
        var isHome   = href === '/' && currentPath === '/';
        var isActive = href !== '/' && currentPath.startsWith(href);
        if (isHome || isActive) el.classList.add('nav-active');
    });

}());
</script>