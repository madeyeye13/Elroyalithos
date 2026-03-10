<?php

namespace App\Http\Controllers;

use App\Models\ECourse;
use App\Models\CourseEnrollment;
use App\Models\CourseReview;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\AdminCourseNotification;
use App\Mail\CourseWelcomeMail;

class ELearningController extends Controller
{
    /**
     * Display the main e-learning courses page
     */
    public function index()
{
    $userCurrency = $this->getUserCurrencyByIP();

    $featuredCourses = ECourse::active()
        ->featured()
        ->with(['modules', 'reviews', 'enrollments'])
        ->get()
        ->map(function ($course) use ($userCurrency) {
            return $this->applyCurrencyToCourse($course, $userCurrency);
        });

    $allCourses = ECourse::active()
        ->with(['modules', 'reviews', 'enrollments'])
        ->get()
        ->map(function ($course) use ($userCurrency) {
            return $this->applyCurrencyToCourse($course, $userCurrency);
        });

    $seo = [
        'title' => 'E-Learning Courses - Elroyalithos',
        'description' => 'Learn culinary and hospitality skills online with our interactive e-learning courses from Elroyalithos Catering Institute.',
        'keywords' => ['e-learning', 'online courses', 'culinary training', 'virtual training'],
        'canonical_url' => url('/e-learning'),
        'og_title' => 'E-Learning Courses - Elroyalithos',
        'og_description' => 'Develop culinary skills through our flexible and professional e-learning programs.',
        'og_image' => asset('images/e-learning-cover.jpg'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'E-Learning Courses - Elroyalithos',
        'twitter_description' => 'Flexible culinary learning at your pace.',
        'twitter_image' => asset('images/e-learning-cover.jpg'),
    ];

    return view('online.e-learning', compact('featuredCourses', 'allCourses', 'userCurrency', 'seo'));
}


    /**
     * Display course details page
     */
    public function show($slug)
    {
        // Get user's currency based on IP location
        $userCurrency = $this->getUserCurrencyByIP();
        
        // Find course by slug
        $course = ECourse::bySlug($slug)
            ->active()
            ->with([
                'modules.videos' => function ($query) {
                    $query->where('is_active', true)->orderBy('order_index');
                },
                'resources',
                'reviews.user',
                'enrollments'
            ])
            ->firstOrFail();

        // Apply currency conversion
        $course = $this->applyCurrencyToCourse($course, $userCurrency);

        // Get approved reviews
        $reviews = $course->approvedReviews()->with('user')->latest()->get();

        // Check if user has purchased this course
        $userHasPurchased = false;
        $userHasReviewed = false;

        if (Auth::check()) {
            $userHasPurchased = $course->isEnrolledBy(Auth::id());
            $userHasReviewed = $course->reviews()
                ->where('user_id', Auth::id())
                ->exists();
        }

        return view('online.e-learning-details', compact(
            'course', 
            'reviews', 
            'userHasPurchased', 
            'userHasReviewed',
            'userCurrency'
        ));
    }

    /**
     * Initialize Paystack payment for course purchase
     */
    // Replace your purchase method with this version that has extensive logging

public function purchase(Request $request, $slug)
{
    $request->validate([
        'email' => 'required|email|max:255',
        'full_name' => 'required|string|max:255',
        'phone' => 'nullable|string|max:20',
    ]);

    Log::info('=== PURCHASE METHOD START ===', [
        'slug' => $slug,
        'email' => $request->email,
        'full_name' => $request->full_name,
        'is_logged_in' => Auth::check(),
        'auth_user_id' => Auth::id(),
        'auth_user_email' => Auth::check() ? Auth::user()->email : null
    ]);

    $course = ECourse::bySlug($slug)->active()->firstOrFail();
    $userCurrency = $this->getUserCurrencyByIP();
    $course = $this->applyCurrencyToCourse($course, $userCurrency);

    Log::info('Course found', ['course_id' => $course->id, 'course_title' => $course->title]);

    // Handle logged-in users vs guests differently
    if (Auth::check()) {
        // For logged-in users, use existing user
        $user = Auth::user();
        
        Log::info('Using logged-in user', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'form_email' => $request->email
        ]);
        
        // Update user info if provided (optional)
        if ($request->full_name !== $user->name || $request->phone !== $user->phone) {
            $user->update([
                'name' => $request->full_name,
                'phone' => $request->phone,
            ]);
            Log::info('Updated user info');
        }
        
        // For logged-in users, use their actual email, not the form email
        $request->merge(['email' => $user->email]);
    } else {
        // For guests, find or create user
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            Log::info('Creating new user for guest checkout');
            // Create temporary user account
            $password = Str::random(12);
            $user = User::create([
                'name' => $request->full_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]);
            
            // Store password to send later
            session(['temp_password_' . $user->id => $password]);
            Log::info('New user created', ['user_id' => $user->id]);
        } else {
            Log::info('Found existing user for guest checkout', ['user_id' => $user->id]);
        }
    }

    // Check if user already has THIS SPECIFIC COURSE with completed payment
    $existingEnrollment = CourseEnrollment::where('e_course_id', $course->id)
        ->where('user_id', $user->id)
        ->where('payment_status', 'completed')
        ->first();

    Log::info('Checking existing enrollment', [
        'existing_enrollment_id' => $existingEnrollment ? $existingEnrollment->id : null,
        'user_id' => $user->id,
        'course_id' => $course->id
    ]);

    if ($existingEnrollment) {
        Log::info('User already purchased this course - redirecting');
        return redirect()->route('e-courses.show', $slug)
            ->with('error', 'You have already purchased this course.');
    }

    // Generate unique reference
    $reference = 'COURSE_' . $course->id . '_' . $user->id . '_' . time() . '_' . Str::random(6);
    
    Log::info('Generated reference', ['reference' => $reference]);

    // Check what enrollments exist before cleanup
    $existingPendingEnrollments = CourseEnrollment::where('e_course_id', $course->id)
        ->where('user_id', $user->id)
        ->whereIn('payment_status', ['pending', 'failed'])
        ->get();
    
    Log::info('Existing pending enrollments before cleanup', [
        'count' => $existingPendingEnrollments->count(),
        'enrollment_ids' => $existingPendingEnrollments->pluck('id')->toArray()
    ]);

    // Delete any existing pending enrollments for this SPECIFIC user and course combination
    $deletedCount1 = CourseEnrollment::where('e_course_id', $course->id)
        ->where('user_id', $user->id)
        ->whereIn('payment_status', ['pending', 'failed'])
        ->delete();

    Log::info('Deleted pending enrollments by user_id', ['deleted_count' => $deletedCount1]);

    // REMOVE OR MODIFY THIS PROBLEMATIC CLEANUP
    // This might be causing issues - let's skip it for now
    /*
    $deletedCount2 = CourseEnrollment::where('e_course_id', $course->id)
        ->where('email', $request->email)
        ->whereIn('payment_status', ['pending', 'failed'])
        ->delete();
    
    Log::info('Deleted pending enrollments by email', ['deleted_count' => $deletedCount2]);
    */

    // Create new enrollment record
    $enrollmentData = [
        'e_course_id' => $course->id,
        'user_id' => $user->id,
        'paid_amount' => $course->display_price ?? $course->price,
        'paid_currency' => $userCurrency,
        'full_name' => $request->full_name,
        'email' => $user->email, // Use actual user email
        'phone' => $request->phone,
        'payment_status' => 'pending',
        'payment_reference' => $reference,
        'enrolled_at' => now(),
    ];

    Log::info('About to create enrollment', $enrollmentData);

    try {
        $enrollment = CourseEnrollment::create($enrollmentData);
        
        Log::info('Created new enrollment successfully', [
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
            'course_id' => $course->id,
            'is_logged_in' => Auth::check(),
            'reference' => $reference
        ]);
    } catch (\Illuminate\Database\QueryException $e) {
        Log::error('Enrollment creation failed', [
            'user_id' => $user->id,
            'course_id' => $course->id,
            'error' => $e->getMessage(),
            'sql_state' => $e->errorInfo[0] ?? null,
            'error_code' => $e->errorInfo[1] ?? null,
            'enrollment_data' => $enrollmentData
        ]);
        
        return redirect()->route('e-courses.show', $slug)
            ->with('error', 'Unable to process enrollment. Please try again. Error: ' . $e->getMessage());
    } catch (\Exception $e) {
        Log::error('General enrollment creation error', [
            'user_id' => $user->id,
            'course_id' => $course->id,
            'error' => $e->getMessage(),
            'enrollment_data' => $enrollmentData
        ]);
        
        return redirect()->route('e-courses.show', $slug)
            ->with('error', 'Unable to process enrollment. Please try again. Error: ' . $e->getMessage());
    }

    // Initialize Paystack payment
    $paystackData = [
        'email' => $user->email,
        'amount' => ($course->display_price ?? $course->price) * 100,
        'currency' => $userCurrency,
        'reference' => $reference,
        'callback_url' => route('e-courses.payment.callback'),
        'metadata' => [
            'course_id' => $course->id,
            'course_title' => $course->title,
            'enrollment_id' => $enrollment->id,
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'is_logged_in_user' => Auth::check() ? 'yes' : 'no',
        ]
    ];

    Log::info('About to initialize Paystack payment', [
        'paystack_data' => $paystackData,
        'amount_in_kobo' => $paystackData['amount']
    ]);

    try {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            'Content-Type' => 'application/json',
        ])->timeout(30)->post('https://api.paystack.co/transaction/initialize', $paystackData);

        Log::info('Paystack response received', [
            'status_code' => $response->status(),
            'successful' => $response->successful(),
            'response_body' => $response->json()
        ]);

        if ($response->successful() && $response->json('status')) {
            $paymentData = $response->json('data');
            
            Log::info('Paystack payment initialized successfully', [
                'reference' => $reference,
                'user_id' => $user->id,
                'course_id' => $course->id,
                'authorization_url' => $paymentData['authorization_url'],
                'is_logged_in' => Auth::check()
            ]);
            
            Log::info('=== REDIRECTING TO PAYSTACK ===', ['url' => $paymentData['authorization_url']]);
            
            return redirect($paymentData['authorization_url']);
        } else {
            // Log the error response
            Log::error('Paystack initialization failed', [
                'response' => $response->json(),
                'status' => $response->status(),
                'user_id' => $user->id,
                'course_id' => $course->id,
                'is_logged_in' => Auth::check()
            ]);
            
            return redirect()->route('e-courses.show', $slug)
                ->with('error', 'Unable to initialize payment. Please check your details and try again.');
        }
    } catch (\Exception $e) {
        Log::error('Paystack API call failed', [
            'error' => $e->getMessage(),
            'user_id' => $user->id,
            'course_id' => $course->id,
            'is_logged_in' => Auth::check(),
            'trace' => $e->getTraceAsString()
        ]);
        
        return redirect()->route('e-courses.show', $slug)
            ->with('error', 'Payment service unavailable. Please try again later. Error: ' . $e->getMessage());
    }
}
    /**
     * Handle Paystack payment callback
     */
    public function paymentCallback(Request $request)
    {
        $reference = $request->query('reference');
        
        if (!$reference) {
            return redirect()->route('e-learning.index')
                ->with('error', 'Invalid payment reference.');
        }

        // Verify payment with Paystack
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
        ])->get("https://api.paystack.co/transaction/verify/{$reference}");

        if (!$response->successful() || !$response->json('status')) {
            return redirect()->route('e-learning.index')
                ->with('error', 'Payment verification failed.');
        }

        $paymentData = $response->json('data');
        
        if ($paymentData['status'] !== 'success') {
            return redirect()->route('e-learning.index')
                ->with('error', 'Payment was not successful.');
        }

        // Find the enrollment record
        $enrollment = CourseEnrollment::where('payment_reference', $reference)->first();
        
        if (!$enrollment) {
            return redirect()->route('e-learning.index')
                ->with('error', 'Enrollment record not found.');
        }

        // Update enrollment as completed
        $enrollment->update([
            'payment_status' => 'completed',
            'payment_verified_at' => now(),
        ]);

        // Handle user account creation/association
        $user = $this->handleUserAccount($enrollment);
        
        // Update enrollment with user_id if it was created
        if (!$enrollment->user_id && $user) {
            $enrollment->update(['user_id' => $user->id]);
        }

        // Get the course for email notifications
        $course = $enrollment->eCourse;

        // Send emails after successful payment
        try {
            $this->sendEmailNotifications($user, $course, $enrollment);
        } catch (\Exception $e) {
            // Log the error but don't stop the process
            Log::error('Email sending failed but payment was successful', [
                'error' => $e->getMessage(),
                'user_email' => $user->email,
                'course_id' => $course->id
            ]);
        }

        // Log the user in if they weren't already
        if (!Auth::check() && $user) {
            Auth::login($user);
        }

        return redirect()->route('e-learning.dashboard')
            ->with('success', 'Course purchased successfully! Welcome to your learning dashboard.');
    }

    /**
     * Handle user account creation or association
     */
    private function handleUserAccount($enrollment)
    {
        // Check if user exists by email
        $user = User::where('email', $enrollment->email)->first();

        if ($user) {
            // Existing user - check if they need a temp password for email
            $tempPassword = session('temp_password_' . $user->id);
            if ($tempPassword) {
                $user->temp_password = $tempPassword;
                // Clear the session
                session()->forget('temp_password_' . $user->id);
            }
            return $user;
        } else {
            // New user - create account
            $password = Str::random(12);
            
            $user = User::create([
                'name' => $enrollment->full_name,
                'email' => $enrollment->email,
                'phone' => $enrollment->phone,
                'password' => Hash::make($password),
                'email_verified_at' => now(), // Auto-verify since they made a purchase
            ]);

            // Store password temporarily for email
            $user->temp_password = $password;

            return $user;
        }
    }



    /**
     * Send email notifications for course purchase
     */
    private function sendEmailNotifications($user, $course, $enrollment)
    {
        try {
            Log::info('Starting email notifications', [
                'user_email' => $user->email,
                'user_has_temp_password' => isset($user->temp_password),
                'course_title' => $course->title
            ]);

            // Send welcome email to customer (for both new users and existing users with temp password)
            if (isset($user->temp_password)) {
                Log::info('Attempting to send welcome email to: ' . $user->email);
                
                // Use the Mailable class
                Mail::to($user->email, $user->name)->send(new CourseWelcomeMail(
                    $user, 
                    $user->temp_password, 
                    $course, 
                    route('e-learning.dashboard')
                ));
                
                Log::info('Welcome email queued/sent to: ' . $user->email);
            } else {
                Log::info('No temp password set, skipping welcome email for existing user: ' . $user->email);
                
                // For existing users without temp password, send a different notification
                $this->sendExistingUserNotification($user, $course);
            }

            // Send notification to admin
            $adminEmail = 'contact@previewyoursite.site';
            
            Mail::to($adminEmail)->send(new AdminCourseNotification(
                $user,
                $course,
                $enrollment,
                $enrollment->paid_amount,
                $enrollment->paid_currency
            ));
            
            Log::info('Admin notification sent for course purchase: ' . $course->title . ' by ' . $user->email);
            
        } catch (\Exception $e) {
            Log::error('Failed to send email notifications: ' . $e->getMessage(), [
                'user_email' => $user->email,
                'course_id' => $course->id,
                'enrollment_id' => $enrollment->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Re-throw the exception so you can see it in your application
            throw $e;
        }
    }


    private function sendExistingUserNotification($user, $course)
    {
        try {
            Log::info('Sending existing user notification to: ' . $user->email);
            
            Mail::send('emails.course-access', [
                'user' => $user,
                'course' => $course,
                'dashboardUrl' => route('e-learning.dashboard'),
            ], function ($message) use ($user, $course) {
                $message->to($user->email, $user->name)
                    ->subject('New Course Access - ' . $course->title);
            });
            
            Log::info('Existing user notification sent to: ' . $user->email);
        } catch (\Exception $e) {
            Log::error('Failed to send existing user notification: ' . $e->getMessage());
        }
    }



    /**
     * Send welcome email to new user
     */
    // private function sendWelcomeEmail($user, $password, $course)
    // {
    //     try {
    //         Mail::send('emails.course-welcome', [
    //             'user' => $user,
    //             'password' => $password,
    //             'course' => $course,
    //             'dashboardUrl' => route('e-learning.dashboard'),
    //         ], function ($message) use ($user, $course) {
    //             $message->to($user->email, $user->name)
    //                 ->subject('Welcome! Your course is ready - ' . $course->title);
    //         });
    //     } catch (\Exception $e) {
    //         Log::error('Failed to send welcome email: ' . $e->getMessage());
    //     }
    // }

    /**
     * Display user's e-learning dashboard
     */
public function dashboard()
{
    if (!Auth::check()) {
        return redirect()->route('login')
            ->with('error', 'Please log in to access your dashboard.');
    }

    $user = Auth::user();
    
    // Get user's enrolled courses with progress calculation
    $enrolledCourses = CourseEnrollment::where('user_id', $user->id)
        ->where('payment_status', 'completed')
        ->with([
            'course.modules.videos' => function ($query) {
                $query->where('is_active', true)->orderBy('order_index');
            },
            'videoProgress' // Load video progress data
        ])
        ->latest()
        ->get()
        ->map(function ($enrollment) {
            // Calculate real-time progress from video watch progress
            $enrollment->current_progress = $enrollment->getCurrentProgress();
            
            // Optionally update the stored progress if it's significantly different
            if (abs($enrollment->current_progress - ($enrollment->progress_percentage ?? 0)) > 5) {
                $enrollment->calculateProgress();
            }
            
            return $enrollment;
        });

    // Get user profile information from the most recent enrollment
    // This ensures we use the information the user provided when enrolling
    $userProfile = $enrolledCourses->first() ?? null;
    
    // If no enrollments exist, fall back to user table data
    if (!$userProfile) {
        $userProfile = (object) [
            'full_name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone ?? null,
            'bio' => $user->bio ?? null,
        ];
    }

    // Get user's currency based on IP location
    $userCurrency = $this->getUserCurrencyByIP();
    
    // Get user's enrolled course IDs
    $enrolledCourseIds = CourseEnrollment::where('user_id', $user->id)
        ->where('payment_status', 'completed')
        ->pluck('e_course_id')
        ->toArray();

    // ✅ Fetch available courses (excluding already enrolled ones) using ECourse model
    $availableCourses = ECourse::active()
        ->whereNotIn('id', $enrolledCourseIds)
        ->with(['modules', 'reviews', 'enrollments'])
        ->get()
        ->map(function ($course) use ($userCurrency) {
            return $this->applyCurrencyToCourse($course, $userCurrency);
        });

    // ✅ Pass it to the view
    return view('online.e-learning-dashboard', compact(
        'enrolledCourses', 
        'userProfile', 
        'availableCourses'
    ));
}
    /**
     * Handle course review submission
     */
    public function review(Request $request, $slug)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'required|string|max:1000',
        ]);

        $course = ECourse::bySlug($slug)->firstOrFail();

        // Check if user purchased the course
        if (!$course->isEnrolledBy(Auth::id())) {
            return redirect()->route('e-courses.show', $slug)
                ->with('error', 'You must purchase this course before reviewing it.');
        }

        // Check if user already reviewed
        if ($course->reviews()->where('user_id', Auth::id())->exists()) {
            return redirect()->route('e-courses.show', $slug)
                ->with('error', 'You have already reviewed this course.');
        }

        // Create review
        CourseReview::create([
            'e_course_id' => $course->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'review' => $request->review,
            'is_approved' => true, // Auto-approve for now
        ]);

        // Update course rating
        $course->updateRating();

        return redirect()->route('e-courses.show', $slug)
            ->with('success', 'Thank you for your review!');
    }

    /**
     * Display course learning page
     */
    public function learn($slug)
    {
        $course = ECourse::bySlug($slug)
            ->active()
            ->with([
                'modules.videos' => function ($query) {
                    $query->where('is_active', true)->orderBy('order_index');
                },
                'resources'
            ])
            ->firstOrFail();

        // Check if user has access
        if (!Auth::check() || !$course->isEnrolledBy(Auth::id())) {
            return redirect()->route('e-courses.show', $slug)
                ->with('error', 'You need to purchase this course to access the content.');
        }

        // Get user's enrollment
        $enrollment = CourseEnrollment::where('e_course_id', $course->id)
            ->where('user_id', Auth::id())
            ->where('payment_status', 'completed')
            ->first();

        return view('online.e-learning-viewer', compact('course', 'enrollment'));
    }

    /**
     * Get user's currency based on IP geolocation
     */
    private function getUserCurrencyByIP()
    {
        try {
            // Get user's IP
            $ip = request()->ip();
            
            // For local development, use a default
            if ($ip === '127.0.0.1' || $ip === '::1') {
                return 'NGN'; // Default to Nigerian Naira for local development
            }

            // Use a geolocation service to get country
            $response = Http::timeout(5)->get("http://ip-api.com/json/{$ip}");
            
            if ($response->successful()) {
                $data = $response->json();
                $countryCode = $data['countryCode'] ?? null;
                
                // Map country codes to currencies
                $currencyMap = [
                    'NG' => 'NGN', // Nigeria
                    'GH' => 'GHS', // Ghana
                    'US' => 'USD', // United States
                    'GB' => 'GBP', // United Kingdom
                    'CA' => 'USD', // Canada (use USD)
                    'AU' => 'USD', // Australia (use USD)
                ];

                // Check if country is in Eurozone
                $eurozoneCountries = ['DE', 'FR', 'IT', 'ES', 'NL', 'BE', 'AT', 'PT', 'IE', 'FI', 'GR', 'LU', 'MT', 'CY', 'EE', 'LV', 'LT', 'SI', 'SK'];
                if (in_array($countryCode, $eurozoneCountries)) {
                    return 'EUR';
                }

                return $currencyMap[$countryCode] ?? 'USD'; // Default to USD
            }
        } catch (\Exception $e) {
            // Log error and fall back to default
            Log::error('Geolocation service error: ' . $e->getMessage());
        }

        // Default fallback
        return 'NGN';
    }

    /**
     * Apply currency conversion to course
     */
    private function applyCurrencyToCourse($course, $targetCurrency)
    {
        if ($course->currency === $targetCurrency) {
            // No conversion needed
            $course->display_price = $course->price;
            $course->display_currency = $course->currency;
            $course->currency_symbol = ECourse::CURRENCY_SYMBOLS[$targetCurrency] ?? $targetCurrency;
        } else {
            // Get converted price
            $convertedPrice = $course->getPriceInCurrency($targetCurrency);
            
            if ($convertedPrice !== null) {
                $course->display_price = $convertedPrice;
                $course->display_currency = $targetCurrency;
                $course->currency_symbol = ECourse::CURRENCY_SYMBOLS[$targetCurrency] ?? $targetCurrency;
            } else {
                // Fallback to original currency
                $course->display_price = $course->price;
                $course->display_currency = $course->currency;
                $course->currency_symbol = ECourse::CURRENCY_SYMBOLS[$course->currency] ?? $course->currency;
            }
        }

        // Handle original price conversion if exists
        if ($course->original_price && $course->original_price > 0) {
            if ($course->original_currency === $targetCurrency) {
                $course->display_original_price = $course->original_price;
            } else {
                // For simplicity, calculate conversion ratio and apply
                if ($course->display_price && $course->price > 0) {
                    $conversionRatio = $course->display_price / $course->price;
                    $course->display_original_price = $course->original_price * $conversionRatio;
                } else {
                    $course->display_original_price = $course->original_price;
                }
            }
            $course->original_currency_symbol = ECourse::CURRENCY_SYMBOLS[$targetCurrency] ?? $targetCurrency;
        }

        return $course;
    }

    /**
     * Get courses by category (if you have categories)
     */
    public function category($category = null)
    {
        $userCurrency = $this->getUserCurrencyByIP();
        
        $query = ECourse::active()->with(['modules', 'reviews', 'enrollments']);
        
        if ($category) {
            // Add category filter if you have category field
            // $query->where('category', $category);
        }
        
        $courses = $query->get()->map(function ($course) use ($userCurrency) {
            return $this->applyCurrencyToCourse($course, $userCurrency);
        });

        return view('online.e-learning', compact('courses', 'userCurrency', 'category'));
    }
}