<?php

namespace App\Services;

use App\Models\CourseRegistration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaystackService
{
    protected $secretKey;
    protected $publicKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key');
        $this->publicKey = config('services.paystack.public_key');
        $this->baseUrl = 'https://api.paystack.co';
    }

    /**
     * Initialize payment transaction
     */
    public function initializePayment(CourseRegistration $registration)
    {
        $reference = $this->generateReference();
        
        $data = [
            'email' => $registration->email,
            'amount' => $registration->amount_to_pay * 100, // Convert to kobo
            'reference' => $reference,
            'currency' => 'NGN',
            'callback_url' => route('payment.callback'),
            'metadata' => [
                'registration_id' => $registration->id,
                'course_id' => $registration->course_id,
                'student_name' => $registration->full_name,
                'course_title' => $registration->course->title,
                'payment_type' => $registration->payment_type,
                'include_hostel' => $registration->include_hostel,
            ],
            'custom_fields' => [
                [
                    'display_name' => 'Course',
                    'variable_name' => 'course',
                    'value' => $registration->course->title
                ],
                [
                    'display_name' => 'Payment Type',
                    'variable_name' => 'payment_type',
                    'value' => $registration->payment_type_display
                ]
            ]
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/transaction/initialize', $data);

        if ($response->successful()) {
            $responseData = $response->json();
            
            if ($responseData['status']) {
                // Update registration with Paystack details
                $registration->initializePaystackPayment(
                    $reference,
                    $responseData['data']['access_code']
                );

                return [
                    'status' => true,
                    'data' => $responseData['data'],
                    'message' => 'Payment initialized successfully'
                ];
            }
        }

        return [
            'status' => false,
            'message' => 'Failed to initialize payment: ' . ($response->json()['message'] ?? 'Unknown error')
        ];
    }

    /**
     * Initialize transaction (used by TuitionController)
     */
    public function initializeTransaction(array $paymentData)
    {
        $data = [
            'email' => $paymentData['email'],
            'amount' => $paymentData['amount'], // Already in kobo
            'reference' => $paymentData['reference'],
            'currency' => 'NGN',
            'callback_url' => $paymentData['callback_url'],
            'metadata' => $paymentData['metadata'] ?? []
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/transaction/initialize', $data);

        if ($response->successful()) {
            $responseData = $response->json();
            
            if ($responseData['status']) {
                return [
                    'status' => true,
                    'data' => $responseData['data'],
                    'message' => 'Transaction initialized successfully'
                ];
            }
        }

        return [
            'status' => false,
            'message' => 'Failed to initialize transaction: ' . ($response->json()['message'] ?? 'Unknown error'),
            'data' => $response->json() ?? []
        ];
    }

    /**
     * Verify payment transaction
     */
    public function verifyPayment($reference)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
        ])->get($this->baseUrl . "/transaction/verify/{$reference}");

        if ($response->successful()) {
            $responseData = $response->json();
            
            if ($responseData['status'] && $responseData['data']['status'] === 'success') {
                return [
                    'status' => true,
                    'data' => $responseData['data'],
                    'message' => 'Payment verified successfully'
                ];
            }
        }

        return [
            'status' => false,
            'data' => $response->json(),
            'message' => 'Payment verification failed'
        ];
    }

    /**
     * Verify transaction (used by TuitionController)
     */
    public function verifyTransaction($reference)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
        ])->get($this->baseUrl . "/transaction/verify/{$reference}");

        if ($response->successful()) {
            $responseData = $response->json();
            
            return [
                'status' => $responseData['status'] ?? false,
                'data' => $responseData['data'] ?? [],
                'message' => $responseData['message'] ?? ($responseData['status'] ? 'Transaction verified successfully' : 'Transaction verification failed')
            ];
        }

        return [
            'status' => false,
            'data' => [],
            'message' => 'Failed to verify transaction: ' . ($response->json()['message'] ?? 'Network error')
        ];
    }

    /**
     * Handle successful payment
     */
    public function handleSuccessfulPayment($reference, $paystackData = [])
    {
        $registration = CourseRegistration::where('paystack_reference', $reference)->first();
        
        if (!$registration) {
            return [
                'status' => false,
                'message' => 'Registration not found'
            ];
        }

        if ($registration->payment_status === 'paid') {
            return [
                'status' => true,
                'message' => 'Payment already processed',
                'registration' => $registration
            ];
        }

        // Confirm payment and generate admission number
        $registration->confirmPayment($paystackData);

        // Send confirmation email (you can implement this)
        // $this->sendPaymentConfirmationEmail($registration);

        return [
            'status' => true,
            'message' => 'Payment confirmed successfully',
            'registration' => $registration->fresh()
        ];
    }

    /**
     * Handle failed payment
     */
    public function handleFailedPayment($reference, $reason = null)
    {
        $registration = CourseRegistration::where('paystack_reference', $reference)->first();
        
        if ($registration) {
            $registration->failPayment($reason);
        }

        return [
            'status' => false,
            'message' => 'Payment failed',
            'registration' => $registration
        ];
    }

    /**
     * Generate unique payment reference
     */
    protected function generateReference()
    {
        return 'ELR_' . time() . '_' . Str::random(6);
    }

    /**
     * Get all transactions for a student
     */
    public function getStudentTransactions($email)
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->secretKey,
        ])->get($this->baseUrl . '/transaction', [
            'customer' => $email
        ]);

        if ($response->successful()) {
            return $response->json();
        }

        return null;
    }

    /**
     * Get payment summary for admin
     */
    public function getPaymentSummary()
    {
        $totalRegistrations = CourseRegistration::count();
        $paidRegistrations = CourseRegistration::where('payment_status', 'paid')->count();
        $pendingPayments = CourseRegistration::where('payment_status', 'pending')->count();
        $failedPayments = CourseRegistration::where('payment_status', 'failed')->count();
        
        $totalRevenue = CourseRegistration::where('payment_status', 'paid')
            ->sum('paid_amount');
        
        $upfrontPayments = CourseRegistration::where('payment_status', 'paid')
            ->where('payment_type', 'upfront')
            ->count();
        
        $fullPayments = CourseRegistration::where('payment_status', 'paid')
            ->where('payment_type', 'full')
            ->count();

        $outstandingBalance = CourseRegistration::where('payment_status', 'paid')
            ->where('payment_type', 'upfront')
            ->sum('balance_amount');

        return [
            'total_registrations' => $totalRegistrations,
            'paid_registrations' => $paidRegistrations,
            'pending_payments' => $pendingPayments,
            'failed_payments' => $failedPayments,
            'total_revenue' => $totalRevenue,
            'formatted_total_revenue' => '₦' . number_format($totalRevenue, 0),
            'upfront_payments' => $upfrontPayments,
            'full_payments' => $fullPayments,
            'outstanding_balance' => $outstandingBalance,
            'formatted_outstanding_balance' => '₦' . number_format($outstandingBalance, 0),
            'conversion_rate' => $totalRegistrations > 0 ? round(($paidRegistrations / $totalRegistrations) * 100, 2) : 0,
        ];
    }
}