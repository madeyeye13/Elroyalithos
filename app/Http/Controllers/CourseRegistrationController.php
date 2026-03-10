<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Currency;
use App\Models\CourseRegistration;
use App\Services\IpDetectionService;
use App\Mail\CourseRegistrationConfirmation;
use App\Mail\AdminCourseRegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;

class CourseRegistrationController extends Controller
{
    protected $ipDetectionService;

    public function __construct(IpDetectionService $ipDetectionService)
    {
        $this->ipDetectionService = $ipDetectionService;
    }

    /**
     * Show the checkout form for a specific course
     */
    public function checkout(Course $course)
    {
        if (!$course->is_active) {
            abort(404, 'Course not found or not available');
        }

        $currentCurrency = $this->getCurrentOrDetectCurrency();
        $availableCurrencies = Currency::active()->get();
        
        // Get pricing packages for the course
        $pricingPackages = $course->getPricingPackages($currentCurrency->id);

        return view('courses.academy-course-checkout', [
            'course' => $course,
            'currentCurrency' => $currentCurrency,
            'availableCurrencies' => $availableCurrencies,
            'pricingPackages' => $pricingPackages,
            'noindex' => true
        ]);
    }

    protected function getCurrentOrDetectCurrency()
    {
        if (session('currency_id')) {
            $currency = Currency::find(session('currency_id'));
            if ($currency) {
                return $currency;
            }
        }

        try {
            $detectedCountry = $this->ipDetectionService->detectCountryFromIp(request()->ip());
            
            $countryCurrencyMap = [
                'US' => 'USD',
                'GB' => 'GBP', 
                'CA' => 'CAD',
                'AU' => 'AUD',
                'NG' => 'NGN',
                'GH' => 'GHS',
                'KE' => 'KES',
                'ZA' => 'ZAR',
            ];

            $currencyCode = $countryCurrencyMap[$detectedCountry] ?? 'NGN';
            $detectedCurrency = Currency::where('code', $currencyCode)->active()->first();
            
            if ($detectedCurrency) {
                session([
                    'currency_id' => $detectedCurrency->id,
                    'currency_code' => $detectedCurrency->code,
                    'currency_symbol' => $detectedCurrency->symbol,
                    'detected_country' => $detectedCountry
                ]);
                
                return $detectedCurrency;
            }
        } catch (\Exception $e) {
            Log::warning('Currency auto-detection failed: ' . $e->getMessage());
        }

        return Currency::getDefault();
    }

    /**
     * Switch currency via AJAX
     */
    public function switchCurrency(Request $request)
    {
        $currencyId = $request->currency_id;
        $currency = Currency::active()->find($currencyId);
        
        if (!$currency) {
            return response()->json(['success' => false, 'message' => 'Invalid currency']);
        }

        session([
            'currency_id' => $currency->id,
            'currency_code' => $currency->code,
            'currency_symbol' => $currency->symbol,
        ]);

        return response()->json([
            'success' => true,
            'currency' => [
                'id' => $currency->id,
                'code' => $currency->code,
                'symbol' => $currency->symbol,
                'name' => $currency->name
            ]
        ]);
    }

   /**
 * Store a new course registration with package support
 */
public function store(Request $request, Course $course)
{
    $validator = Validator::make($request->all(), [
        'full_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'date_of_birth' => 'required|date|before:today',
        'phone_number' => 'required|string|max:20',
        'qualification' => 'nullable|string|max:255',
        'state' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:255',
        'country' => 'nullable|string|max:255',
        'culinary_skills' => 'required|in:yes,no',
        'referral_source' => 'nullable|string|max:255',
        'training_start_date' => 'required|date|after:today',
        'package_type' => 'required|in:basic,premium',
        'payment_type' => 'required|in:full,upfront',
        'include_hostel' => 'boolean',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $validator->errors()
        ], 422);
    }

    try {
        DB::beginTransaction();

        $currencyId = session('currency_id') ?? Currency::getDefault()->id;
        $currency = Currency::find($currencyId);

        // Get pricing packages
        $pricingPackages = $course->getPricingPackages($currencyId);
        $selectedPackage = $pricingPackages[$request->package_type];
        
        // Get detailed pricing information for the database fields
        $coursePrice = $course->coursePrices()
            ->where('currency_id', $currencyId)
            ->where('is_active', true)
            ->first();

        if (!$coursePrice) {
            // Fall back to course model values for NGN
            $coursePrice = (object) [
                'course_fee' => $course->course_fee,
                'registration_fee' => $course->registration_fee,
                'premium_package_fee' => $course->premium_package_fee,
                'hostel_fee' => $course->hostel_fee,
                'discounted_price' => $course->discounted_price ?? 0,
                'premium_discounted_price' => $course->premium_discounted_price ?? 0,
            ];
        }

        // Calculate pricing components
        $packageType = $request->package_type;
        $includeHostel = $request->boolean('include_hostel');
        
        // Determine course fee based on package type
        $courseFee = $packageType === 'basic' ? $coursePrice->course_fee : $coursePrice->premium_package_fee;
        $registrationFee = $packageType === 'basic' ? $coursePrice->registration_fee : 0;
        $hostelFee = $includeHostel ? ($pricingPackages['hostel_fee'] ?? 0) : 0;
        
        // Calculate discount amount
        $discountAmount = 0;
        if ($packageType === 'basic' && ($coursePrice->discounted_price ?? 0) > 0) {
            $discountAmount = $coursePrice->course_fee - $coursePrice->discounted_price;
        } elseif ($packageType === 'premium' && ($coursePrice->premium_discounted_price ?? 0) > 0) {
            $discountAmount = $coursePrice->premium_package_fee - $coursePrice->premium_discounted_price;
        }
        
        // Calculate total amount
        $totalAmount = $selectedPackage['total'] + $hostelFee;
        
        $amountToPay = $request->payment_type === 'upfront' 
            ? round($totalAmount * 0.7, 2) 
            : $totalAmount;
            
        $balanceAmount = $request->payment_type === 'upfront' 
            ? $totalAmount - $amountToPay 
            : 0;

        // Prepare the registration data array
        $registrationData = [
            'course_id' => $course->id,
            'currency_id' => $currencyId,
            'full_name' => $request->full_name,
            'email' => $request->email,
            'date_of_birth' => $request->date_of_birth,
            'phone_number' => $request->phone_number,
            'qualification' => $request->qualification,
            'state' => $request->state,
            'city' => $request->city,
            'country' => $request->country,
            'user_ip' => $request->ip(),
            'detected_country' => session('detected_country'),
            'culinary_skills' => $request->culinary_skills,
            'referral_source' => $request->referral_source,
            'training_start_date' => $request->training_start_date,
            'package_type' => $request->package_type,
            'payment_type' => $request->payment_type,
            'include_hostel' => $includeHostel,
            'total_amount' => $totalAmount,
            'amount_to_pay' => $amountToPay,
            'balance_amount' => $balanceAmount,
            'payment_status' => 'pending',
            'admission_status' => 'pending',
            // ADD THE MISSING REQUIRED FIELDS:
            'course_fee' => $courseFee,
            'registration_fee' => $registrationFee,
            'hostel_fee' => $hostelFee,
            'discount_amount' => $discountAmount,
        ];

        // Check for existing registration
        $existingRegistration = CourseRegistration::where('course_id', $course->id)
            ->where('email', $request->email)
            ->first();

        if ($existingRegistration) {
            if (in_array($existingRegistration->payment_status, ['paid', 'completed'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already successfully registered for this course with this email address.'
                ], 409);
            } elseif (in_array($existingRegistration->payment_status, ['pending', 'failed'])) {
                // Update the existing registration with all fields including the missing ones
                $registrationData['failure_reason'] = null;
                $registrationData['paystack_reference'] = null;
                $registrationData['paystack_access_code'] = null;
                
                $existingRegistration->update($registrationData);
                
                $registration = $existingRegistration;
                $isRetry = true;
            }
        } else {
            // Create new registration with all required fields
            $registration = CourseRegistration::create($registrationData);
            $isRetry = false;
        }

        DB::commit();

        // Initialize payment based on currency
        $paymentData = $this->initializePayment($registration);

        if (!$paymentData['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed. Please try again.'
            ], 500);
        }

        $message = $isRetry 
            ? 'Registration updated! Redirecting to payment...' 
            : 'Registration successful! Redirecting to payment...';

        return response()->json([
            'success' => true,
            'message' => $message,
            'registration_id' => $registration->id,
            'payment_data' => $paymentData['data']
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Course registration failed: ' . $e->getMessage(), [
            'course_id' => $course->id,
            'request_data' => $request->all(),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Registration failed. Please try again.'
        ], 500);
    }
}

    /**
 * Calculate course pricing for AJAX requests with new package support
 */
public function calculatePricing(Request $request, Course $course)
{
    $packageType = $request->input('package_type', 'basic');
    $includeHostel = $request->boolean('include_hostel');
    $paymentType = $request->input('payment_type', 'full');
    $currencyId = $request->input('currency_id') ?? session('currency_id') ?? Currency::getDefault()->id;
    
    // Get course pricing for the selected currency
    $coursePrice = $course->coursePrices()
        ->where('currency_id', $currencyId)
        ->where('is_active', true)
        ->first();

    if (!$coursePrice) {
        // Fall back to NGN if currency not found
        $ngnCurrency = Currency::where('code', 'NGN')->first();
        if ($ngnCurrency) {
            $coursePrice = $course->coursePrices()
                ->where('currency_id', $ngnCurrency->id)
                ->where('is_active', true)
                ->first();
        }
    }

    $currency = Currency::find($currencyId) ?? Currency::getDefault();

    if (!$coursePrice) {
        // Ultimate fallback to course model values
        $coursePrice = (object) [
            'course_fee' => $course->course_fee,
            'registration_fee' => $course->registration_fee,
            'premium_package_fee' => $course->premium_package_fee,
            'hostel_fee' => $course->hostel_fee,
            'discounted_price' => $course->discounted_price ?? 0,
            'premium_discounted_price' => 0,
            'currency' => $currency,
            'has_discount' => ($course->discounted_price ?? 0) > 0 && ($course->discounted_price ?? 0) < $course->course_fee,
            'has_premium_discount' => false
        ];
    } else {
        $coursePrice->currency = $currency;
        $coursePrice->has_discount = ($coursePrice->discounted_price ?? 0) > 0 && $coursePrice->discounted_price < $coursePrice->course_fee;
        $coursePrice->has_premium_discount = ($coursePrice->premium_discounted_price ?? 0) > 0 && $coursePrice->premium_discounted_price < $coursePrice->premium_package_fee;
    }

    // Calculate basic package pricing
    $basicCourseFee = $coursePrice->has_discount ? $coursePrice->discounted_price : $coursePrice->course_fee;
    $basicRegistrationFee = $coursePrice->registration_fee;
    $basicTotal = $basicCourseFee + $basicRegistrationFee;

    // Calculate premium package pricing
    $premiumPackageFee = $coursePrice->premium_package_fee;
    $premiumTotal = $coursePrice->has_premium_discount ? ($coursePrice->premium_discounted_price ?? $premiumPackageFee) : $premiumPackageFee;

    // Calculate hostel fee
    $hostelFee = $coursePrice->hostel_fee ?? 0;

    // Get selected package total
    $packageTotal = $packageType === 'premium' ? $premiumTotal : $basicTotal;
    
    // Calculate final total with hostel if included
    $totalAmount = $packageTotal + ($includeHostel ? $hostelFee : 0);
    
    $amountToPay = $paymentType === 'upfront' 
        ? round($totalAmount * 0.7, 2) 
        : $totalAmount;
        
    $balanceAmount = $paymentType === 'upfront' 
        ? $totalAmount - $amountToPay 
        : 0;

    // Prepare detailed breakdown for frontend JavaScript
    $breakdown = [
        // Basic package details
        'basic_course_fee' => $coursePrice->course_fee,
        'basic_discounted_price' => $coursePrice->discounted_price ?? 0,
        'basic_registration_fee' => $basicRegistrationFee,
        'basic_total' => $basicTotal,
        'basic_has_discount' => $coursePrice->has_discount,
        'basic_effective_course_fee' => $basicCourseFee,
        
        // Premium package details
        'premium_package_fee' => $premiumPackageFee,
        'premium_discounted_price' => $coursePrice->premium_discounted_price ?? 0,
        'premium_total' => $premiumTotal,
        'premium_has_discount' => $coursePrice->has_premium_discount,
        
        // Hostel fee
        'hostel_fee' => $hostelFee,
        
        // Selected package totals
        'selected_package_total' => $packageTotal,
        'final_total' => $totalAmount,
        
        // Payment calculations
        'upfront_amount' => round($totalAmount * 0.7, 2),
        'full_amount' => $totalAmount,
        
        // Legacy compatibility
        'package_fee' => $packageTotal,
        'formatted_package_fee' => $currency->formatPrice($packageTotal),
        'formatted_hostel_fee' => $currency->formatPrice($hostelFee),
    ];
    
    Log::info('calculatePricing debug', [
        'currency_id' => $currencyId,
        'package_type' => $packageType,
        'include_hostel' => $includeHostel,
        'hostel_fee' => $hostelFee,
        'total_amount' => $totalAmount,
        'amount_to_pay' => $amountToPay,
        'breakdown' => $breakdown
    ]);
    
    // Get pricing packages for includes/excludes/notes
    $pricingPackages = $course->getPricingPackages($currencyId);
    $selectedPackage = $pricingPackages[$packageType];
    
    return response()->json([
        'success' => true,
        'package_type' => $packageType,
        'package_name' => $selectedPackage['name'],
        'total_amount' => $totalAmount,
        'amount_to_pay' => $amountToPay,
        'balance_amount' => $balanceAmount,
        'currency_code' => $currency->code,
        'currency_symbol' => $currency->symbol,
        'currency_name' => $currency->name,
        'formatted_total' => $currency->formatPrice($totalAmount),
        'formatted_amount_to_pay' => $currency->formatPrice($amountToPay),
        'formatted_balance' => $balanceAmount > 0 ? $currency->formatPrice($balanceAmount) : null,
        'breakdown' => $breakdown,
        'includes' => $selectedPackage['includes'],
        'excludes' => $selectedPackage['excludes'],
        'note' => $selectedPackage['note']
    ]);
}

    /**
 * Initialize payment routing based on currency
 */
private function initializePayment(CourseRegistration $registration)
{
    $currency = $registration->currency;
    
    Log::info('Payment initialization started', [
        'registration_id' => $registration->id,
        'currency' => $currency->code,
        'amount' => $registration->amount_to_pay
    ]);
    
    switch ($currency->code) {
        case 'NGN':
            return $this->initializePaystackPayment($registration);
            
        case 'USD':
        case 'EUR': 
        case 'GBP':
            // Check if Paystack supports these currencies directly
            return $this->initializePaystackInternationalPayment($registration);
            
        case 'FCFA':
        case 'XAF':
            // FCFA is not supported by Paystack - need conversion or alternative gateway
            Log::warning('FCFA payment detected - converting to NGN', [
                'registration_id' => $registration->id,
                'fcfa_amount' => $registration->amount_to_pay
            ]);
            return $this->initializePaystackPaymentWithConversion($registration);
            
        default:
            // For all other currencies, convert to NGN
            return $this->initializePaystackPaymentWithConversion($registration);
    }
}

    /**
 * Initialize Paystack payment (NGN) - FIXED VERSION
 */
private function initializePaystackPayment(CourseRegistration $registration)
{
    try {
        $reference = 'REG_' . $registration->id . '_' . time();
        
        // FIX: Proper conversion to integer kobo
        $amountInNaira = round($registration->amount_to_pay, 2);
        $amount = (int) ($amountInNaira * 100); // Convert to kobo as integer
        
        Log::info('NGN Paystack payment initialization', [
            'registration_id' => $registration->id,
            'naira_amount' => $amountInNaira,
            'kobo_amount' => $amount,
            'reference' => $reference
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            'Content-Type' => 'application/json',
        ])->post(config('services.paystack.payment_url') . '/transaction/initialize', [
            'reference' => $reference,
            'amount' => $amount, // Integer kobo amount
            'email' => $registration->email,
            'currency' => 'NGN',
            'callback_url' => route('course.registration.payment.success'),
            'metadata' => [
                'registration_id' => $registration->id,
                'course_title' => $registration->course->title,
                'student_name' => $registration->full_name,
                'package_type' => $registration->package_type,
                'payment_type' => $registration->payment_type,
                'include_hostel' => $registration->include_hostel,
                'original_currency' => $registration->currency->code,
                'naira_amount' => $amountInNaira,
            ],
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            if ($data['status']) {
                $registration->initializePaystackPayment(
                    $reference, 
                    $data['data']['access_code']
                );

                Log::info('NGN Paystack payment initialized successfully', [
                    'registration_id' => $registration->id,
                    'reference' => $reference,
                    'access_code' => $data['data']['access_code']
                ]);

                return [
                    'success' => true,
                    'data' => [
                        'reference' => $reference,
                        'access_code' => $data['data']['access_code'],
                        'authorization_url' => $data['data']['authorization_url']
                    ]
                ];
            }
        }

        Log::error('NGN Paystack initialization failed', [
            'response' => $response->json(),
            'registration_id' => $registration->id,
            'amount_sent' => $amount
        ]);
        return ['success' => false];

    } catch (\Exception $e) {
        Log::error('NGN Paystack initialization error: ' . $e->getMessage(), [
            'registration_id' => $registration->id,
            'amount_to_pay' => $registration->amount_to_pay,
            'trace' => $e->getTraceAsString()
        ]);
        return ['success' => false];
    }
}

/**
 * Initialize Paystack payment for international currencies (USD, EUR, GBP) - NEW
 */
private function initializePaystackInternationalPayment(CourseRegistration $registration)
{
    try {
        $reference = 'REG_' . $registration->id . '_' . time();
        $currency = $registration->currency;
        
        // Convert to smallest unit (cents/pence) - multiply by 100
        $amountInMainUnit = round($registration->amount_to_pay, 2);
        $amount = (int) ($amountInMainUnit * 100); // Convert to cents/pence
        
        Log::info('International Paystack payment initialization', [
            'registration_id' => $registration->id,
            'currency' => $currency->code,
            'main_unit_amount' => $amountInMainUnit,
            'smallest_unit_amount' => $amount,
            'reference' => $reference
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            'Content-Type' => 'application/json',
        ])->post(config('services.paystack.payment_url') . '/transaction/initialize', [
            'reference' => $reference,
            'amount' => $amount, // Integer amount in smallest unit
            'email' => $registration->email,
            'currency' => $currency->code, // USD, EUR, GBP
            'callback_url' => route('course.registration.payment.success'),
            'metadata' => [
                'registration_id' => $registration->id,
                'course_title' => $registration->course->title,
                'student_name' => $registration->full_name,
                'package_type' => $registration->package_type,
                'payment_type' => $registration->payment_type,
                'include_hostel' => $registration->include_hostel,
                'original_currency' => $currency->code,
                'main_unit_amount' => $amountInMainUnit,
            ],
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            if ($data['status']) {
                $registration->initializePaystackPayment($reference, $data['data']['access_code']);

                Log::info('International Paystack payment initialized successfully', [
                    'registration_id' => $registration->id,
                    'currency' => $currency->code,
                    'reference' => $reference
                ]);

                return [
                    'success' => true,
                    'data' => [
                        'reference' => $reference,
                        'access_code' => $data['data']['access_code'],
                        'authorization_url' => $data['data']['authorization_url']
                    ]
                ];
            }
        }

        Log::error('International Paystack initialization failed', [
            'response' => $response->json(),
            'registration_id' => $registration->id,
            'currency' => $currency->code,
            'amount_sent' => $amount
        ]);
        return ['success' => false];

    } catch (\Exception $e) {
        Log::error('International Paystack initialization error: ' . $e->getMessage(), [
            'registration_id' => $registration->id,
            'currency' => $registration->currency->code,
            'trace' => $e->getTraceAsString()
        ]);
        return ['success' => false];
    }
}

    /**
 * Initialize Paystack payment with currency conversion - FIXED VERSION
 */
private function initializePaystackPaymentWithConversion(CourseRegistration $registration)
{
    try {
        $originalCurrency = $registration->currency;
        $originalAmount = $registration->amount_to_pay;
        
        // Get NGN currency for conversion
        $ngnCurrency = Currency::where('code', 'NGN')->first();
        if (!$ngnCurrency) {
            Log::error('NGN currency not found for conversion', [
                'registration_id' => $registration->id,
                'original_currency' => $originalCurrency->code
            ]);
            return ['success' => false];
        }
        
        // Convert to NGN using exchange rate and round to 2 decimal places
        $ngnAmount = round($originalAmount / $originalCurrency->exchange_rate, 2);
        
        // Convert NGN to kobo (integer)
        $amount = (int) ($ngnAmount * 100);
        
        $reference = 'REG_' . $registration->id . '_' . time();
        
        Log::info('Currency conversion for Paystack', [
            'registration_id' => $registration->id,
            'original_currency' => $originalCurrency->code,
            'original_amount' => $originalAmount,
            'exchange_rate' => $originalCurrency->exchange_rate,
            'converted_ngn' => $ngnAmount,
            'kobo_amount' => $amount,
            'reference' => $reference
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            'Content-Type' => 'application/json',
        ])->post(config('services.paystack.payment_url') . '/transaction/initialize', [
            'reference' => $reference,
            'amount' => $amount, // Integer kobo amount
            'email' => $registration->email,
            'currency' => 'NGN', // Always NGN for converted payments
            'callback_url' => route('course.registration.payment.success'),
            'metadata' => [
                'registration_id' => $registration->id,
                'course_title' => $registration->course->title,
                'student_name' => $registration->full_name,
                'package_type' => $registration->package_type,
                'payment_type' => $registration->payment_type,
                'include_hostel' => $registration->include_hostel,
                'original_currency' => $originalCurrency->code,
                'original_amount' => $originalAmount,
                'ngn_amount' => $ngnAmount,
                'exchange_rate' => $originalCurrency->exchange_rate,
                'conversion_type' => 'currency_converted',
            ],
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            if ($data['status']) {
                $registration->initializePaystackPayment($reference, $data['data']['access_code']);

                Log::info('Conversion Paystack payment initialized successfully', [
                    'registration_id' => $registration->id,
                    'original_currency' => $originalCurrency->code,
                    'reference' => $reference,
                    'converted_amount' => $ngnAmount
                ]);

                return [
                    'success' => true,
                    'data' => [
                        'reference' => $reference,
                        'access_code' => $data['data']['access_code'],
                        'authorization_url' => $data['data']['authorization_url'],
                        'converted_amount' => $ngnAmount,
                        'original_amount' => $originalAmount,
                        'original_currency' => $originalCurrency->code,
                        'conversion_info' => [
                            'exchange_rate' => $originalCurrency->exchange_rate,
                            'note' => 'Payment converted from ' . $originalCurrency->code . ' to NGN'
                        ]
                    ]
                ];
            }
        }

        Log::error('Conversion Paystack initialization failed', [
            'response' => $response->json(),
            'registration_id' => $registration->id,
            'original_currency' => $originalCurrency->code,
            'conversion_details' => [
                'original_amount' => $originalAmount,
                'ngn_amount' => $ngnAmount,
                'kobo_amount' => $amount,
                'exchange_rate' => $originalCurrency->exchange_rate
            ]
        ]);
        return ['success' => false];

    } catch (\Exception $e) {
        Log::error('Conversion Paystack initialization error: ' . $e->getMessage(), [
            'registration_id' => $registration->id,
            'original_currency' => $registration->currency->code,
            'original_amount' => $registration->amount_to_pay,
            'trace' => $e->getTraceAsString()
        ]);
        return ['success' => false];
    }
}

    /**
     * Handle successful payment callback
     */
    public function paymentSuccess(Request $request)
    {
        $reference = $request->reference;
        
        if (!$reference) {
            return redirect()->route('academy')->with('error', 'Invalid payment reference');
        }

        try {
            // Verify payment with Paystack
            $paymentData = $this->verifyPaystackPayment($reference);
            
            if ($paymentData['success'] && $paymentData['data']['status'] === 'success') {
                $registration = CourseRegistration::where('paystack_reference', $reference)->first();
                
                if ($registration) {
                    // Confirm payment and generate admission number
                    $registration->confirmPayment($paymentData['data']);
                    
                    // Reload the registration to get the admission number
                    $registration->refresh();
                    
                    // Send confirmation emails
                    $this->sendConfirmationEmails($registration);
                    
                    return redirect()->route('registration.success', $registration->id)
                        ->with('success', 'Payment successful! Welcome to the course.');
                }
            }
            
            return redirect()->route('academy')->with('error', 'Payment verification failed');
            
        } catch (\Exception $e) {
            Log::error('Payment verification failed: ' . $e->getMessage(), [
                'reference' => $reference,
                'stack_trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('academy')->with('error', 'Payment processing failed');
        }
    }

    /**
     * Handle failed payment callback
     */
    public function paymentFailed(Request $request)
    {
        $reference = $request->reference;
        
        if ($reference) {
            $registration = CourseRegistration::where('paystack_reference', $reference)->first();
            if ($registration) {
                $registration->failPayment('Payment was cancelled or failed');
            }
        }
        
        return redirect()->route('academy')->with('error', 'Payment was cancelled or failed. Please try again.');
    }

    /**
     * Show registration success page
     */
    public function success(CourseRegistration $registration)
    {
        if ($registration->payment_status !== 'paid') {
            abort(404);
        }

        return view('courses.registration-success', compact('registration'));
    }

    /**
     * Get registration details (for admin or student)
     */
    public function show(CourseRegistration $registration)
    {
        $registration->load('course', 'currency');
        
        return view('courses.registration-details', compact('registration'));
    }

    /**
     * Verify Paystack payment
     */
    private function verifyPaystackPayment($reference)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.paystack.secret_key'),
            ])->get(config('services.paystack.payment_url') . '/transaction/verify/' . $reference);

            if ($response->successful()) {
                $data = $response->json();
                
                return [
                    'success' => true,
                    'data' => $data['data']
                ];
            }

            return ['success' => false];

        } catch (\Exception $e) {
            Log::error('Paystack verification error: ' . $e->getMessage());
            return ['success' => false];
        }
    }

    /**
     * Send confirmation emails
     */
    private function sendConfirmationEmails(CourseRegistration $registration)
    {
        try {
            // Ensure the registration has all required relationships loaded
            $registration->load('course', 'currency');
            
            // Validate that we have the admission number
            if (!$registration->admission_number) {
                Log::error('Cannot send emails: Missing admission number', [
                    'registration_id' => $registration->id,
                    'email' => $registration->email
                ]);
                return;
            }
            
            // Send confirmation email to student
            Log::info('Sending confirmation email to student', [
                'registration_id' => $registration->id,
                'email' => $registration->email,
                'admission_number' => $registration->admission_number,
                'package_type' => $registration->package_type,
                'currency' => $registration->currency->code
            ]);
            
            Mail::to($registration->email)->send(
                new CourseRegistrationConfirmation($registration)
            );

            // Send notification email to admin
            $adminEmail = config('mail.admin_email', 'contact@previewyoursite.site');
            
            Log::info('Sending notification email to admin', [
                'registration_id' => $registration->id,
                'admin_email' => $adminEmail,
                'admission_number' => $registration->admission_number,
                'package_type' => $registration->package_type,
                'currency' => $registration->currency->code
            ]);
            
            Mail::to($adminEmail)->send(
                new AdminCourseRegistrationNotification($registration)
            );

            Log::info('All confirmation emails sent successfully', [
                'registration_id' => $registration->id,
                'admission_number' => $registration->admission_number
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to send confirmation emails: ' . $e->getMessage(), [
                'registration_id' => $registration->id ?? null,
                'email' => $registration->email ?? null,
                'admission_number' => $registration->admission_number ?? null,
                'stack_trace' => $e->getTraceAsString()
            ]);
        }
    }
}