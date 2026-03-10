<?php

namespace App\Http\Controllers;

use App\Models\ECourse;
use App\Models\CourseEnrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\AdminCourseNotification;
use App\Mail\CourseWelcomeMail;

class DashboardCourseController extends Controller
{
    /**
     * Display available courses for enrolled students
     */
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please log in to access courses.');
        }

        $user = Auth::user();
        
        // Get user's currency based on IP location
        $userCurrency = $this->getUserCurrencyByIP();
        
        // Get user's enrolled course IDs (DASHBOARDCONTROLLER.PHP)
        $enrolledCourseIds = CourseEnrollment::where('user_id', $user->id)
            ->where('payment_status', 'completed')
            ->pluck('e_course_id')
            ->toArray();

        // Get available courses (excluding already enrolled ones)
        $availableCourses = ECourse::active()
            ->whereNotIn('id', $enrolledCourseIds)
            ->with(['modules', 'reviews', 'enrollments'])
            ->get()
            ->map(function ($course) use ($userCurrency) {
                return $this->applyCurrencyToCourse($course, $userCurrency);
            });

        // Get enrolled courses for reference
        $enrolledCourses = ECourse::active()
            ->whereIn('id', $enrolledCourseIds)
            ->with(['modules', 'reviews', 'enrollments'])
            ->get()
            ->map(function ($course) use ($userCurrency) {
                return $this->applyCurrencyToCourse($course, $userCurrency);
            });

        return view('online.e-learning', compact(
            'availableCourses', 
            'enrolledCourses', 
            'userCurrency',
            'featuredCourses', 
            'allCourses', 
            'userCurrency'
        ));
    }

    /**
     * Show course details for authenticated users
     */
    public function show($slug)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please log in to view course details.');
        }

        $user = Auth::user();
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
        $userHasPurchased = $course->isEnrolledBy($user->id);
        
        // Check if user has reviewed this course
        $userHasReviewed = $course->reviews()
            ->where('user_id', $user->id)
            ->exists();

        return view('online.e-learning-details', compact(
            'course', 
            'reviews', 
            'userHasPurchased', 
            'userHasReviewed',
            'userCurrency'
        ));
    }

    /**
     * Purchase course for authenticated user (simplified - no form needed)
     */
    public function purchase(Request $request, $slug)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Please log in to purchase courses.');
        }

        $user = Auth::user();
        $course = ECourse::bySlug($slug)->active()->firstOrFail();
        $userCurrency = $this->getUserCurrencyByIP();
        $course = $this->applyCurrencyToCourse($course, $userCurrency);

        // Check if user already has this course
        $existingEnrollment = CourseEnrollment::where('e_course_id', $course->id)
            ->where('user_id', $user->id)
            ->where('payment_status', 'completed')
            ->first();

        if ($existingEnrollment) {
            return redirect()->route('dashboard.courses.show', $slug)
                ->with('error', 'You have already purchased this course.');
        }

        // Delete any pending enrollments for this user and course
        CourseEnrollment::where('e_course_id', $course->id)
            ->where('user_id', $user->id)
            ->where('payment_status', 'pending')
            ->delete();

        // Generate unique reference
        $reference = 'DASHBOARD_COURSE_' . $course->id . '_' . $user->id . '_' . time() . '_' . Str::random(6);

        // Create enrollment record with user's existing information
        try {
            $enrollment = CourseEnrollment::create([
                'e_course_id' => $course->id,
                'user_id' => $user->id,
                'paid_amount' => $course->display_price ?? $course->price,
                'paid_currency' => $userCurrency,
                'full_name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'payment_status' => 'pending',
                'payment_reference' => $reference,
                'enrolled_at' => now(),
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('dashboard.courses.show', $slug)
                ->with('error', 'Unable to process enrollment. Please try again.');
        }

        // Initialize Paystack payment
        $paystackData = [
            'email' => $user->email,
            'amount' => ($course->display_price ?? $course->price) * 100,
            'currency' => $userCurrency,
            'reference' => $reference,
            'callback_url' => route('dashboard.courses.payment.callback'),
            'metadata' => [
                'course_id' => $course->id,
                'course_title' => $course->title,
                'enrollment_id' => $enrollment->id,
                'user_id' => $user->id,
                'full_name' => $user->name,
                'phone' => $user->phone,
                'source' => 'dashboard'
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            'Content-Type' => 'application/json',
        ])->post('https://api.paystack.co/transaction/initialize', $paystackData);

        if ($response->successful() && $response->json('status')) {
            $paymentData = $response->json('data');
            return redirect($paymentData['authorization_url']);
        } else {
            // Delete the enrollment if payment initialization fails
            $enrollment->delete();
            
            return redirect()->route('dashboard.courses.show', $slug)
                ->with('error', 'Unable to initialize payment. Please try again.');
        }
    }

    /**
     * Handle Paystack payment callback for dashboard purchases
     */
    public function paymentCallback(Request $request)
    {
        $reference = $request->query('reference');
        
        if (!$reference) {
            return redirect()->route('dashboard.courses.index')
                ->with('error', 'Invalid payment reference.');
        }

        // Verify payment with Paystack
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
        ])->get("https://api.paystack.co/transaction/verify/{$reference}");

        if (!$response->successful() || !$response->json('status')) {
            return redirect()->route('dashboard.courses.index')
                ->with('error', 'Payment verification failed.');
        }

        $paymentData = $response->json('data');
        
        if ($paymentData['status'] !== 'success') {
            return redirect()->route('dashboard.courses.index')
                ->with('error', 'Payment was not successful.');
        }

        // Find the enrollment record
        $enrollment = CourseEnrollment::where('payment_reference', $reference)->first();
        
        if (!$enrollment) {
            return redirect()->route('dashboard.courses.index')
                ->with('error', 'Enrollment record not found.');
        }

        // Update enrollment as completed
        $enrollment->update([
            'payment_status' => 'completed',
            'payment_verified_at' => now(),
        ]);

        $user = $enrollment->user;
        $course = $enrollment->eCourse;

        // Send admin notification
        try {
            $adminEmail = 'contact@previewyoursite.site';
            Mail::to($adminEmail)->send(new AdminCourseNotification(
                $user,
                $course,
                $enrollment,
                $enrollment->paid_amount,
                $enrollment->paid_currency
            ));
        } catch (\Exception $e) {
            Log::error('Failed to send admin notification for dashboard purchase', [
                'error' => $e->getMessage(),
                'user_id' => $user->id,
                'course_id' => $course->id
            ]);
        }

        return redirect()->route('e-learning.dashboard')
            ->with('success', 'Course purchased successfully! You can now access your new course.');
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
}