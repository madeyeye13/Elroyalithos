<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomPaymentRequest;
use App\Http\Requests\ExistingStudentRequest;
use App\Models\CourseRegistration;
use App\Models\CustomPayment;
use App\Services\PaystackService;
use App\Mail\PaymentConfirmationMail;
use App\Mail\AdminPaymentNotificationMail;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Models\Course;

class TuitionController extends Controller
{
    protected $paystackService;

    public function __construct(PaystackService $paystackService)
    {
        $this->paystackService = $paystackService;
    }

    /**
     * Display the tuition fee page
     */
    public function index()
{
    $seo = [
        'title' => 'Tuition Fee - Elroyalithos',
        'description' => 'View tuition fees and payment options for Elroyalithos Catering Institute. Invest in your culinary future with transparent pricing and flexible plans.',
        'keywords' => ['tuition', 'fees', 'culinary school', 'payment plans', 'Elroyalithos'],
        'canonical_url' => url('/tuition-fee'),
        'og_title' => 'Tuition Fees - Elroyalithos',
        'og_description' => 'Find out our tuition fees and flexible payment options to invest in your culinary career.',
        'og_image' => asset('images/tuition-fee-cover.jpg'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'Tuition Fees - Elroyalithos',
        'twitter_description' => 'Invest in your culinary education with affordable tuition at Elroyalithos.',
        'twitter_image' => asset('images/tuition-fee-cover.jpg'),
    ];

    return view('tuition.tuition-fee', compact('seo'));
}

    /**
     * Check existing student details
     */
    public function checkStudent(ExistingStudentRequest $request): JsonResponse
    {
        try {
            $admissionNumber = strtoupper(trim($request->validated()['admission_number']));
            
            $student = CourseRegistration::with('course')
                ->where('admission_number', $admissionNumber)
                ->where('admission_status', 'admitted')
                ->first();

            if (!$student) {
                return response()->json([
                    'success' => false,
                    'message' => 'Student not found or not yet admitted. Please check your admission number.'
                ], 404);
            }

            // Calculate outstanding balance
            $outstanding = max(0, $student->total_amount - $student->paid_amount);

            if ($outstanding <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No outstanding fees found for this student.'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'name' => $student->full_name,
                    'admission' => $student->admission_number,
                    'course' => $student->course->title ?? 'N/A',
                    'start_date' => $student->training_start_date?->format('F j, Y') ?? 'N/A',
                    'upfront_paid' => $student->paid_amount,
                    'outstanding' => $outstanding,
                    'email' => $student->email,
                    'formatted_upfront' => '₦' . number_format($student->paid_amount, 2),
                    'formatted_outstanding' => '₦' . number_format($outstanding, 2)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error checking student: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while checking student details. Please try again.'
            ], 500);
        }
    }

    /**
     * Process existing student payment
     */
    public function processExistingStudentPayment(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'admission_number' => 'required|string|max:50'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid admission number provided.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $admissionNumber = strtoupper(trim($request->admission_number));
            
            $student = CourseRegistration::where('admission_number', $admissionNumber)
                ->where('admission_status', 'admitted')
                ->lockForUpdate()
                ->first();

            if (!$student) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Student not found.'
                ], 404);
            }

            $outstanding = max(0, $student->total_amount - $student->paid_amount);

            if ($outstanding <= 0) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'No outstanding fees to pay.'
                ], 400);
            }

            // Initialize Paystack payment
            $paymentData = [
                'amount' => $outstanding * 100, // Convert to kobo
                'email' => $student->email,
                'reference' => $this->generatePaymentReference('STU'),
                'callback_url' => route('tuition.payment.callback'),
                'metadata' => [
                    'type' => 'existing_student',
                    'student_id' => $student->id,
                    'admission_number' => $student->admission_number,
                    'full_name' => $student->full_name,
                    'amount' => $outstanding
                ]
            ];

            $paystackResponse = $this->paystackService->initializeTransaction($paymentData);

            if (!$paystackResponse['status']) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Payment initialization failed. Please try again.'
                ], 500);
            }

            // Update student record with payment reference
            $student->update([
                'paystack_reference' => $paymentData['reference'],
                'paystack_access_code' => $paystackResponse['data']['access_code'],
                'paystack_response' => json_encode($paystackResponse)
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => [
                    'authorization_url' => $paystackResponse['data']['authorization_url'],
                    'access_code' => $paystackResponse['data']['access_code'],
                    'reference' => $paymentData['reference']
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing existing student payment: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed. Please try again.'
            ], 500);
        }
    }

    /**
     * Process custom payment
     */
    public function processCustomPayment(CustomPaymentRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $validatedData = $request->validated();
            
            // Create custom payment record
            $customPayment = CustomPayment::create([
                'full_name' => $validatedData['full_name'],
                'email' => $validatedData['email'],
                'course_applied_for' => $validatedData['course_applied_for'],
                'amount' => $validatedData['amount'],
                'payment_status' => 'pending',
                'payment_method' => 'paystack',
                'notes' => $validatedData['notes'] ?? null
            ]);

            // Initialize Paystack payment
            $paymentData = [
                'amount' => $validatedData['amount'] * 100, // Convert to kobo
                'email' => $validatedData['email'],
                'reference' => $customPayment->payment_reference,
                'callback_url' => route('tuition.payment.callback'),
                'metadata' => [
                    'type' => 'custom_payment',
                    'custom_payment_id' => $customPayment->id,
                    'full_name' => $validatedData['full_name'],
                    'course_applied_for' => $validatedData['course_applied_for'],
                    'amount' => $validatedData['amount']
                ]
            ];

            $paystackResponse = $this->paystackService->initializeTransaction($paymentData);

            if (!$paystackResponse['status']) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Payment initialization failed. Please try again.'
                ], 500);
            }

            // Update custom payment with Paystack response
            $customPayment->update([
                'payment_metadata' => [
                    'paystack_response' => $paystackResponse,
                    'access_code' => $paystackResponse['data']['access_code']
                ]
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => [
                    'authorization_url' => $paystackResponse['data']['authorization_url'],
                    'access_code' => $paystackResponse['data']['access_code'],
                    'reference' => $customPayment->payment_reference
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing custom payment: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed. Please try again.'
            ], 500);
        }
    }

    /**
     * Handle Paystack payment callback
     */
    public function handlePaymentCallback(Request $request)
    {
        try {
            $reference = $request->query('reference');
            
            if (!$reference) {
                return redirect()->route('tuition.index')->with('error', 'Invalid payment reference.');
            }

            // Verify payment with Paystack
            $verificationResponse = $this->paystackService->verifyTransaction($reference);

            if (!$verificationResponse['status'] || $verificationResponse['data']['status'] !== 'success') {
                return redirect()->route('tuition.index')->with('error', 'Payment verification failed.');
            }

            DB::beginTransaction();

            $paymentData = $verificationResponse['data'];
            $metadata = $paymentData['metadata'];

            if ($metadata['type'] === 'existing_student') {
                $this->handleExistingStudentPaymentSuccess($paymentData, $metadata);
            } elseif ($metadata['type'] === 'custom_payment') {
                $this->handleCustomPaymentSuccess($paymentData, $metadata);
            }

            DB::commit();

            return redirect()->route('tuition.index')->with('success', 'Payment completed successfully! You will receive a confirmation email shortly.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error handling payment callback: ' . $e->getMessage());
            
            return redirect()->route('tuition.index')->with('error', 'Payment processing failed. Please contact support.');
        }
    }

    /**
     * Handle successful existing student payment
     */
    private function handleExistingStudentPaymentSuccess($paymentData, $metadata)
    {
        $student = CourseRegistration::findOrFail($metadata['student_id']);
        
        $paidAmount = $paymentData['amount'] / 100; // Convert from kobo
        $newTotalPaid = $student->paid_amount + $paidAmount;
        $newBalance = max(0, $student->total_amount - $newTotalPaid);

        $student->update([
            'paid_amount' => $newTotalPaid,
            'balance_amount' => $newBalance,
            'payment_status' => $newBalance <= 0 ? 'completed' : 'partial',
            'payment_completed_at' => $newBalance <= 0 ? now() : $student->payment_completed_at,
            'paystack_response' => json_encode($paymentData)
        ]);

        // Send email notifications
        $this->sendPaymentNotifications($student->email, $student->full_name, $paidAmount, 'existing_student', [
            'admission_number' => $student->admission_number,
            'course' => $student->course->title ?? 'N/A',
            'remaining_balance' => $newBalance
        ]);
    }

    /**
     * Handle successful custom payment
     */
    private function handleCustomPaymentSuccess($paymentData, $metadata)
    {
        $customPayment = CustomPayment::findOrFail($metadata['custom_payment_id']);
        
        $customPayment->update([
            'payment_status' => 'completed',
            'payment_date' => now(),
            'payment_metadata' => array_merge($customPayment->payment_metadata ?? [], [
                'paystack_verification' => $paymentData
            ])
        ]);

        // Send email notifications
        $this->sendPaymentNotifications($customPayment->email, $customPayment->full_name, $customPayment->amount, 'custom_payment', [
            'course_applied_for' => $customPayment->course_applied_for,
            'payment_reference' => $customPayment->payment_reference
        ]);
    }

    /**
     * Send payment notification emails
     */
    private function sendPaymentNotifications($email, $fullName, $amount, $type, $additionalData = [])
    {
        try {
            // Send confirmation email to student
            Mail::to($email)->send(new PaymentConfirmationMail($fullName, $amount, $type, $additionalData));

            // Send notification email to admin
            $adminEmail = config('mail.admin_email', 'contact@previewyoursite.site');
            Mail::to($adminEmail)->send(new AdminPaymentNotificationMail($fullName, $email, $amount, $type, $additionalData));

        } catch (\Exception $e) {
            Log::error('Error sending payment notifications: ' . $e->getMessage());
        }
    }

    /**
     * Generate unique payment reference
     */
    private function generatePaymentReference($prefix = 'CUL'): string
    {
        do {
            $reference = $prefix . '-' . strtoupper(uniqid()) . '-' . rand(1000, 9999);
        } while (
            CourseRegistration::where('paystack_reference', $reference)->exists() ||
            CustomPayment::where('payment_reference', $reference)->exists()
        );

        return $reference;
    }
}