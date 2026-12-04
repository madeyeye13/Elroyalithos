<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Models\BlogPost;
use App\Models\Course;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ELearningController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CourseRegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseVideoController;
use App\Http\Controllers\DashboardCourseController;
use App\Http\Controllers\GeneralCourseController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\TuitionController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ConsultationController;

Route::get('/', function () {
    $recentPosts = BlogPost::with(['category', 'author'])
        ->published()
        ->recentlyPublished()
        ->limit(4)
        ->get();

    $featuredCourses = Course::active()
        ->where('is_featured', true)
        ->ordered()
        ->limit(4)
        ->get();

    $seo = [
        'title' => 'El Royalithos | Culinary School in Lagos & Online Courses',
        'description' => 'El Royalithos Catering Institute is the Number 1 culinary school in Nigeria offering online cooking classes, chef training, and certificate programs.',
        'keywords' => ['catering courses', 'Elroyalithos', 'culinary school', 'learn cooking', 'chef training'],
        'canonical_url' => url('/'),
        'og_title' => 'El Royalithos | Culinary School in Lagos & Online Courses',
        'og_description' => 'El Royalithos Catering Institute is the Number 1 culinary school in Nigeria offering online cooking classes, chef training, and certificate programs.',
        'og_image' => asset('image/logo.png'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'EL Royalithos Catering Institute',
        'twitter_description' => 'El Royalithos Catering Institute is the Number 1 culinary school in Nigeria offering online cooking classes, chef training, and certificate programs.',
        'twitter_image' => asset('images/homepage-og-image.jpg'),
    ];

    return view('welcome', compact('recentPosts', 'featuredCourses', 'seo'));
});

Route::get('/contact', function () {
    $seo = [
        'title' => 'Contact Us - EL Royalithos Catering Institute',
        'description' => 'Get in touch with EL Royalithos Catering Institute for inquiries, course details, or partnership opportunities.',
        'keywords' => ['contact EL Royalithos', 'inquiries', 'culinary courses'],
        'canonical_url' => url('/contact'),
        'og_title' => 'Contact EL Royalithos',
        'og_description' => 'We are here to answer your questions about our courses and services.',
        'og_image' => asset('images/contact-og-image.jpg'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'Contact EL Royalithos Catering Institute',
        'twitter_description' => 'Reach out to us for any questions about our culinary programs and services.',
        'twitter_image' => asset('images/contact-og-image.jpg'),
    ];
    return view('contact', compact('seo'));
})->name('contact');



Route::get('/lagos', function () {
    $seo = [
    'title' => 'Best Culinary School in Lagos | EL Royalithos Chef Academy',
    'description' => 'Join EL Royalithos, Lagos\' top culinary school. Get hands-on chef training, baking and pastry courses, and online cooking classes with certification. Start your culinary journey today!',
    'keywords' => ['culinary school in Lagos', 'chef training Nigeria', 'online culinary classes', 'baking school Lagos'],
    'canonical_url' => url('/lagos'),
    'og_title' => 'Best Culinary School in Lagos | EL Royalithos Chef Academy',
    'og_description' => 'Get expert chef training and culinary certification in Lagos. Learn to cook, bake, and lead in the kitchen with EL Royalithos Culinary School.',
    'og_image' => asset('images/contact-og-image.jpg'),
    'twitter_card' => 'summary_large_image',
    'twitter_title' => 'Best Culinary School in Lagos | EL Royalithos',
    'twitter_description' => 'Hands-on chef training, pastry classes, and online culinary courses in Lagos. EL Royalithos helps you start your career with confidence.',
    'twitter_image' => asset('images/contact-og-image.jpg'),
];

    return view('lagos', compact('seo'));
})->name('lagos');


Route::get('/kids-culinary', function () {
    $seo = [
        'title' => 'KIDS CULINARY CLASS | EL ROYALITHOS',
        'description' => 'Join our Kids Culinary Class in Lagos from 4th - 15th August 2025! Fun, hands-on cooking lessons for children, guided by expert chefs. Let your kids learn, create, and enjoy delicious meals.',
        'keywords' => ['culinary school', 'online course', 'culinary courses'],
        'canonical_url' => url('/kids-culinary'),
        'og_title' => 'KIDS CULINARY CLASS | Lagos',
        'og_description' => 'Looking for a top-rated culinary school? Discover hands-on courses, expert chefs, and certificate programs to launch your cooking career. Enroll today!',
        'og_image' => asset('images/contact-og-image.jpg'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'KIDS CULINARY CLASS| Lagos',
        'twitter_description' => 'Looking for a top-rated culinary school? Discover hands-on courses, expert chefs, and certificate programs to launch your cooking career. Enroll today!',
        'twitter_image' => asset('images/contact-og-image.jpg'),
    ];
    return view('kids-culinary', compact('seo'));
})->name('kidsculinary');


Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');

// Additional SEO-friendly blog routes
Route::get('/blog/search', [BlogController::class, 'search'])->name('blog.search');
Route::get('/blog/category/{category:slug}', [BlogController::class, 'category'])->name('blog.category');
Route::get('/blog/tag/{tag}', [BlogController::class, 'tag'])->name('blog.tag');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');

// SEO Routes
Route::get('/blog/feed/rss', [BlogController::class, 'rss'])->name('blog.rss');
Route::get('/blog/sitemap.xml', [BlogController::class, 'sitemap'])->name('blog.sitemap');

Route::post('/blog/comments', [BlogController::class, 'storeComment'])->name('blog.comments.store');
Route::post('/blog/comments/{comment}/like', [BlogController::class, 'likeComment'])->name('blog.comments.like');

Route::post('/blog/comments', [CommentController::class, 'store'])->name('blog.comments.store');
Route::post('/blog/comments/{comment}/like', [CommentController::class, 'like'])->name('blog.comments.like');


// ABOUT PAGE
Route::get('/about', function () {
    $seo = [
        'title' => 'About Us - EL Royalithos Catering Institute',
        'description' => 'Learn about our mission, vision, and commitment to training world-class chefs and hospitality professionals.',
        'keywords' => ['about EL Royalithos', 'culinary training', 'catering institute', 'Nigeria'],
        'canonical_url' => url('/about'),
        'og_title' => 'About EL Royalithos Catering Institute',
        'og_description' => 'Discover our story and our dedication to culinary education.',
        'og_image' => asset('images/about-og-image.jpg'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'About EL Royalithos Catering Institute',
        'twitter_description' => 'Discover our story and our dedication to culinary education.',
        'twitter_image' => asset('images/about-og-image.jpg'),
    ];
    return view('about', compact('seo'));
})->name('about');



Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');




// Newsletter routes
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:5,60') // at most 5 sign-up attempts per IP per hour
    ->name('newsletter.subscribe');
Route::get('/newsletter/confirm/{token}', [NewsletterController::class, 'confirm'])
    ->middleware('throttle:30,1')
    ->name('newsletter.confirm');
Route::get('newsletter/unsubscribe/{token}', [NewsletterController::class, 'unsubscribe'])
    ->name('newsletter.unsubscribe');

// Admin routes (add middleware as needed)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/admin/newsletter/send', [NewsletterController::class, 'sendNewsletter'])->name('admin.newsletter.send');
});



//COURSES PAGE
Route::get('/academy', [CourseController::class, 'index'])->name('academy');

Route::get('/academy/{course:slug}', [CourseController::class, 'show'])->name('academy.course.details');

Route::get('/academy/{course:slug}/checkout', [CourseRegistrationController::class, 'checkout'])->name('academy.course.checkout');
Route::post('/academy/{course:slug}/register', [CourseRegistrationController::class, 'store'])->name('course.registration.store');

// Payment Routes
Route::get('/course-registration/payment/success', [CourseRegistrationController::class, 'paymentSuccess'])->name('course.registration.payment.success');
Route::get('/course-registration/payment/failed', [CourseRegistrationController::class, 'paymentFailed'])->name('course.registration.payment.failed');

// Registration Management Routes
Route::get('/registration/{registration}/success', [CourseRegistrationController::class, 'success'])->name('registration.success');
Route::get('/registration/{registration}', [CourseRegistrationController::class, 'show'])->name('registration.show');

// AJAX Routes for dynamic pricing
Route::post('/academy/{course:slug}/calculate-pricing', [CourseRegistrationController::class, 'calculatePricing'])->name('course.calculate.pricing');

// API routes for AJAX functionality
Route::post('/api/courses/suggestions', [CourseController::class, 'getSuggestions']);
Route::post('/api/courses/description-options', [CourseController::class, 'getDescriptionOptions']);
Route::post('/api/courses/validate-seo', [CourseController::class, 'validateSeo']);

// Public course routes (if you still need these separate from academy)
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');

Route::post('/switch-currency', [CourseRegistrationController::class, 'switchCurrency'])
    ->name('currency.switch');

Route::post('/course/{course}/calculate-pricing', [CourseRegistrationController::class, 'calculatePricing'])
    ->name('course.calculate.pricing');



// Guest routes (only accessible when not authenticated)
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Registration routes
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    // Password reset routes
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.store');
});

// Logout route (accessible when authenticated)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');



//E-LEARNING


// Remove this static route:
// Route::get('/e-learning', function () {
//     return view('online.e-learning');
// });



/*
|--------------------------------------------------------------------------
| E-learning Routes
|--------------------------------------------------------------------------
*/

// Public e-learning routes
Route::get('/e-learning', [ELearningController::class, 'index'])->name('e-learning.index');
Route::get('/e-courses/{slug}', [ELearningController::class, 'show'])->name('e-courses.show');

// ✅ MOVE THIS OUTSIDE AUTH MIDDLEWARE - Allow guests to purchase
Route::post('/e-courses/{slug}/purchase', [ELearningController::class, 'purchase'])->name('e-courses.purchase');

// Payment callback route (should remain public for Paystack to access)
Route::get('/e-courses/payment/callback', [ELearningController::class, 'paymentCallback'])->name('e-courses.payment.callback');

// Protected e-learning routes (require authentication)
Route::middleware(['auth'])->group(function () {
    // Dashboard route
    Route::get('/e-learning-dashboard', [ELearningController::class, 'dashboard'])->name('e-learning.dashboard');
    Route::get('/dashboard/courses', [DashboardCourseController::class, 'index'])->name('dashboard.courses.index');
    
    // Course interaction routes (these still need auth)
    Route::post('/e-courses/{slug}/review', [ELearningController::class, 'review'])->name('e-courses.review');
    Route::get('/e-courses/{slug}/learn', [ELearningController::class, 'learn'])->name('e-courses.learn');
});

// Keep your viewer route for backwards compatibility
Route::get('/e-learning-viewer', function () {
    return view('online.e-learning-viewer');
});

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Course Video Routes
|--------------------------------------------------------------------------
*/


Route::middleware(['auth'])->prefix('course')->group(function () {
    Route::get('/video/{videoId}', [CourseVideoController::class, 'getVideo'])->name('course.video.get');
    Route::get('/video/{videoId}/stream', [CourseVideoController::class, 'streamVideo'])->name('course.video.stream');
    Route::post('/video/track', [CourseVideoController::class, 'trackView'])->name('course.video.track');
    Route::post('/video/progress', [CourseVideoController::class, 'updateProgress'])->name('course.video.progress');
    Route::get('/video/progress/{videoId}', [CourseVideoController::class, 'getProgress'])->name('course.video.progress.get');
    Route::get('/video/{videoId}/download', [CourseVideoController::class, 'downloadVideo'])->name('course.video.download');
    
    // Add this debug route temporarily
    Route::get('/video/{videoId}/debug', [CourseVideoController::class, 'debugVideo'])->name('course.video.debug');
});

// Also add this route outside the middleware group for easier access during debugging
Route::get('/debug/video/{videoId}', [CourseVideoController::class, 'debugVideo'])->name('debug.video');

/*
|--------------------------------------------------------------------------
| Redirect Routes
|--------------------------------------------------------------------------
*/

// Redirect root to e-learning index
// Route::get('/', function () {
//     return redirect()->route('e-learning.index');
// });

// Redirect /home to dashboard if authenticated, otherwise to e-learning index
Route::get('/home', function () {
    return auth()->check() 
        ? redirect()->route('e-learning.dashboard') 
        : redirect()->route('e-learning.index');
})->name('home');


// PUBLIC ROUTES - No authentication required
Route::get('/general-courses', [GeneralCourseController::class, 'index'])->name('general-courses.index');
Route::post('/general-course/verify-access', [GeneralCourseController::class, 'verifyAccess'])->name('general-course.verify-access');
Route::get('/general-course/{course}/viewer', [GeneralCourseController::class, 'viewer'])->name('general-course.viewer');
Route::get('/general-course/saved-code', [GeneralCourseController::class, 'getSavedCode'])->name('general-course.saved-code');
Route::delete('/general-course/clear-saved-code', [GeneralCourseController::class, 'clearSavedCode'])->name('general-course.clear-saved-code');

// NEW ROUTES for video streaming and progress tracking
Route::get('/general-course/{course}/video/{video}/stream', [GeneralCourseController::class, 'streamVideo'])->name('general-course.stream-video');
Route::get('/general-course/{course}/video/{video}/player', [GeneralCourseController::class, 'getVideoPlayer'])->name('general-course.video-player');
Route::post('/general-course/{course}/video/{video}/progress', [GeneralCourseController::class, 'updateProgress'])->name('general-course.update-progress');

// Optional: Route for downloading resources
Route::get('/general-course/{course}/resource/{resource}/download', [GeneralCourseController::class, 'downloadResource'])->name('general-course.download-resource');



//chat

// Chat routes
Route::post('/chat/send', [ChatController::class, 'sendMessage'])->name('chat.send');
Route::get('/chat/messages', [ChatController::class, 'getMessages'])->name('chat.messages');

// Admin routes
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/chat', [ChatController::class, 'adminDashboard'])->name('admin.chat');
    Route::get('/admin/chat/conversation/{id}', [ChatController::class, 'getConversation'])->name('admin.chat.conversation');
    Route::post('/admin/chat/reply/{id}', [ChatController::class, 'adminReply'])->name('admin.chat.reply');
    Route::post('/admin/chat/end/{id}', [ChatController::class, 'endChat'])->name('admin.chat.end');
});



// Tuition Fee Routes
Route::get('/tuition-fee', [TuitionController::class, 'index'])->name('tuition.index');
Route::post('/tuition/check-student', [TuitionController::class, 'checkStudent'])->name('tuition.check.student');
Route::post('/tuition/process-existing-student', [TuitionController::class, 'processExistingStudentPayment'])->name('tuition.process.existing');
Route::post('/tuition/process-custom-payment', [TuitionController::class, 'processCustomPayment'])->name('tuition.process.custom');
Route::get('/tuition/payment/callback', [TuitionController::class, 'handlePaymentCallback'])->name('tuition.payment.callback');


// Sitemap generation routes (protected with key and IP)
Route::get('/clear-caches-5da5f34e3c99c5b9e2', [SitemapController::class, 'clearCaches'])
    ->name('clear.caches');

Route::get('/generate-sitemap-5da5f34e3c99c5b9e2', [SitemapController::class, 'generateSitemap'])
    ->name('sitemap.generate');

// Fallback sitemap generation route
Route::get('/generate-sitemap-fallback-5da5f34e3c99c5b9e2', [SitemapController::class, 'generateSitemapFallback'])
    ->name('sitemap.generate.fallback');

// Debug route to check table structures
Route::get('/debug-tables-5da5f34e3c99c5b9e2', [SitemapController::class, 'debugTables'])
    ->name('debug.tables');

// Public sitemap route
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])
    ->name('sitemap');
    
//     Route::get('/optimize-clear', function(){
//     Artisan::call('optimize:clear');
//     Artisan::call('cache:clear');
//     Artisan::call('view:clear');
//     echo 'Cache cleared successfully!';
// });

// Route::get('/test', function () {
//     return 'It works!';
// });


// Route::get('/optimize-laravel', function () {
//     Artisan::call('config:cache');
//     Artisan::call('route:cache');
//     Artisan::call('view:cache');
    
//     return 'Laravel optimized successfully!';
// });


// Route::get('/run-currency-seeder', function () {
//     Artisan::call('db:seed', [
//         '--class' => 'Database\\Seeders\\CurrencySeeder'
//     ]);

//     return '✅ CurrencySeeder has been run successfully.';
// });

Route::get('/terms-and-conditions', function () {
    return view('terms');
})->name('terms');


Route::get('/privacy-policy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/consultation', [ConsultationController::class, 'index'])->name('consultation');
Route::post('/consultation', [ConsultationController::class, 'store'])->name('consultation.store');