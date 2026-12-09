<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CourseRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'currency_id',
        'admission_number',
        'full_name',
        'email',
        'date_of_birth',
        'phone_number',
        'qualification',
        'state',
        'city',
        'country',
        'user_ip',
        'detected_country',
        'culinary_skills',
        'referral_source',
        'training_start_date',
        'package_type', // 'basic' or 'premium'
        'payment_type', // 'full' or 'upfront'
        'include_hostel',
        'total_amount',
        'amount_to_pay',
        'paid_amount',
        'balance_amount',
        'paystack_reference',
        'paystack_access_code',
        'paystack_response',
        'payment_status',
        'admission_status',
        'payment_completed_at',
        'admitted_at',
        'reminder_1_sent_at',
        'reminder_2_sent_at',
        'notes',
        'metadata',
        // Legacy fields for backward compatibility
        'course_fee',
        'discounted_price',
        'registration_fee',
        'hostel_fee',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'training_start_date' => 'date',
        'course_fee' => 'decimal:2',
        'discounted_price' => 'decimal:2',
        'registration_fee' => 'decimal:2',
        'hostel_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_to_pay' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'include_hostel' => 'boolean',
        'paystack_response' => 'array',
        'metadata' => 'array',
        'payment_completed_at' => 'datetime',
        'admitted_at'          => 'datetime',
        'reminder_1_sent_at'   => 'datetime',
        'reminder_2_sent_at'   => 'datetime',
    ];

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    // Package-aware accessors
    protected function isSinglePackageCourse(): bool
    {
        return $this->course && $this->course->isSinglePackage();
    }

    public function getPackageDisplayNameAttribute()
    {
        if ($this->isSinglePackageCourse()) {
            return $this->course->package_name ?: 'Programme Fee';
        }

        $packages = [
            'basic' => 'Basic Package',
            'premium' => 'Premium All-Inclusive Package'
        ];
        
        return $packages[$this->package_type] ?? 'Basic Package';
    }

    public function getPackageInclusionsAttribute()
    {
        if ($this->isSinglePackageCourse()) {
            return array_values(array_filter($this->course->package_includes ?? []));
        }

        if ($this->package_type === 'premium') {
            return [
                'Course tuition',
                'Registration fee',
                'Uniform',
                'Kitchen safety shoes',
                'Notebook',
                'Ingredients for practicals',
                'Certificate'
            ];
        }
        
        // Basic package
        return [
            'Course tuition',
            'Uniform',
            'Kitchen safety shoes',
            'Notebook'
        ];
    }

    public function getPackageExclusionsAttribute()
    {
        if ($this->isSinglePackageCourse()) {
            return [];
        }

        if ($this->package_type === 'premium') {
            return ['Hostel accommodation'];
        }
        
        // Basic package
        return [
            'Ingredients for practicals',
            'Certificate',
            'Hostel accommodation'
        ];
    }

    public function getPackageNoteAttribute()
    {
        if ($this->isSinglePackageCourse()) {
            return null;
        }

        if ($this->package_type === 'premium') {
            return 'Everything included except hostel accommodation';
        }
        
        return 'Certificate and practical ingredients are additional costs';
    }

    // Currency-aware accessors
    public function getFormattedTotalAmountAttribute()
    {
        $currency = $this->currency ?: Currency::getDefault();
        return $currency->formatPrice($this->total_amount);
    }

    public function getFormattedAmountToPayAttribute()
    {
        $currency = $this->currency ?: Currency::getDefault();
        return $currency->formatPrice($this->amount_to_pay);
    }

    public function getFormattedBalanceAmountAttribute()
    {
        $currency = $this->currency ?: Currency::getDefault();
        return $currency->formatPrice($this->balance_amount);
    }

    public function getPaymentTypeDisplayAttribute()
    {
        return $this->payment_type === 'upfront' ? '70% Upfront Payment' : 'Full Payment';
    }

    public function getIsFullyPaidAttribute()
    {
        return $this->payment_status === 'paid' && $this->balance_amount <= 0;
    }

    public function getHasBalanceAttribute()
    {
        return $this->balance_amount > 0;
    }

    // Get comprehensive package summary
    public function getPackageSummary()
    {
        $currency = $this->currency ?: Currency::getDefault();
        
        return [
            'package_type' => $this->package_type,
            'package_name' => $this->package_display_name,
            'inclusions' => $this->package_inclusions,
            'exclusions' => $this->package_exclusions,
            'note' => $this->package_note,
            'includes_hostel' => $this->include_hostel,
            'payment_type' => $this->payment_type_display,
            'total_amount' => $this->formatted_total_amount,
            'amount_paid' => $this->formatted_amount_to_pay,
            'balance_due' => $this->has_balance ? $this->formatted_balance_amount : 'None',
            'currency' => $currency->code,
        ];
    }

    // Enhanced student information summary
    public function getStudentSummary()
    {
        return [
            'admission_number' => $this->admission_number,
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'course' => $this->course->title,
            'location' => $this->getFullLocation(),
            'package' => $this->package_display_name,
            'payment_type' => $this->payment_type_display,
            'payment_status' => ucfirst($this->payment_status),
            'admission_status' => ucfirst($this->admission_status),
            'currency' => $this->currency ? $this->currency->code : 'NGN',
            'total_amount' => $this->formatted_total_amount,
            'amount_paid' => $this->formatted_amount_to_pay,
            'balance' => $this->has_balance ? $this->formatted_balance_amount : 'None',
            'includes_hostel' => $this->include_hostel ? 'Yes' : 'No',
            'training_start_date' => $this->training_start_date?->format('M d, Y') ?? 'To be confirmed',
            'admitted_date' => $this->admitted_at ? $this->admitted_at->format('M d, Y') : 'Pending',
        ];
    }

    public function getFullLocation()
    {
        $location = [];
        if ($this->city) $location[] = $this->city;
        if ($this->state) $location[] = $this->state;
        if ($this->country) $location[] = $this->country;
        
        // Add detected country if different
        if ($this->detected_country && $this->detected_country !== $this->country) {
            $location[] = "(Detected: {$this->detected_country})";
        }
        
        return implode(', ', $location) ?: 'Not specified';
    }

    // Calculate amounts based on package type and options
    public function calculateAmounts($courseData = null, $currencyId = null)
    {
        if (!$this->course) {
            throw new \Exception('Course relationship is required for amount calculation');
        }
        
        // Get pricing packages from the course
        $pricingPackages = $this->course->getPricingPackages($currencyId ?: $this->currency_id);
        $selectedPackage = $pricingPackages[$this->package_type ?? 'basic'] ?? $pricingPackages['basic'];
        
        $totalAmount = $selectedPackage['total'];
        
        // Add hostel fee if selected
        if ($this->include_hostel && $pricingPackages['hostel_fee']) {
            $totalAmount += $pricingPackages['hostel_fee'];
        }
        
        // Calculate amount to pay based on payment type
        $amountToPay = $this->payment_type === 'upfront' 
            ? round($totalAmount * 0.7, 2) 
            : $totalAmount;
            
        $balanceAmount = $this->payment_type === 'upfront' 
            ? $totalAmount - $amountToPay 
            : 0;
        
        return [
            'total_amount' => $totalAmount,
            'amount_to_pay' => $amountToPay,
            'balance_amount' => $balanceAmount
        ];
    }

    // Boot method to auto-calculate amounts and set currency
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($registration) {
            // Set currency if not provided
            if (!$registration->currency_id) {
                $registration->currency_id = session('currency_id') ?? Currency::getDefault()->id;
            }
            
            // Set user IP and detected country
            if (!$registration->user_ip) {
                $registration->user_ip = request()->ip();
                $registration->detected_country = session('detected_country');
            }
            
            // Set default package type if not provided
            if (!$registration->package_type) {
                $registration->package_type = 'basic';
            }
            
            // Calculate amounts if not already set
            if (!$registration->total_amount && $registration->course) {
                $amounts = $registration->calculateAmounts();
                $registration->total_amount = $amounts['total_amount'];
                $registration->amount_to_pay = $amounts['amount_to_pay'];
                $registration->balance_amount = $amounts['balance_amount'];
            }
        });
        
        static::updating(function ($registration) {
            // Recalculate amounts if relevant fields changed
            if ($registration->isDirty(['package_type', 'include_hostel', 'payment_type', 'currency_id'])) {
                if ($registration->course) {
                    $amounts = $registration->calculateAmounts();
                    $registration->total_amount = $amounts['total_amount'];
                    $registration->amount_to_pay = $amounts['amount_to_pay'];
                    $registration->balance_amount = $amounts['balance_amount'];
                }
            }
        });
    }

    // Scopes
    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    public function scopeAdmitted($query)
    {
        return $query->where('admission_status', 'admitted');
    }

    public function scopePending($query)
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeBasicPackage($query)
    {
        return $query->where('package_type', 'basic');
    }

    public function scopePremiumPackage($query)
    {
        return $query->where('package_type', 'premium');
    }

    // Keep all existing methods...
    public function generateAdmissionNumber()
    {
        $maxAttempts = 100;
        $attempts = 0;
        
        do {
            $year = now()->format('y');
            $randomDigits = str_pad(mt_rand(100000, 999999), 6, '0', STR_PAD_LEFT);
            $admissionNumber = 'ELR' . $year . $randomDigits;
            $exists = self::where('admission_number', $admissionNumber)->exists();
            $attempts++;
            
            if ($attempts >= $maxAttempts) {
                $timestamp = now()->format('His');
                $random = mt_rand(100, 999);
                $admissionNumber = 'ELR' . $year . $timestamp . $random;
                break;
            }
            
        } while ($exists);
        
        return $admissionNumber;
    }

    public function initializePaystackPayment($reference, $accessCode)
    {
        $this->update([
            'paystack_reference' => $reference,
            'paystack_access_code' => $accessCode,
        ]);
    }

    public function confirmPayment($paystackResponse = [])
    {
        try {
            DB::beginTransaction();
            
            if (!$this->admission_number) {
                $admissionNumber = $this->generateAdmissionNumber();
            } else {
                $admissionNumber = $this->admission_number;
            }
            
            $this->update([
                'payment_status' => 'paid',
                'admission_status' => 'admitted',
                'paid_amount' => $this->amount_to_pay,
                'payment_completed_at' => now(),
                'admitted_at' => now(),
                'paystack_response' => $paystackResponse,
                'admission_number' => $admissionNumber,
            ]);
            
            DB::commit();
            
            Log::info('Payment confirmed successfully', [
                'registration_id' => $this->id,
                'admission_number' => $admissionNumber,
                'package_type' => $this->package_type,
                'amount_paid' => $this->amount_to_pay,
                'currency' => $this->currency->code ?? 'NGN'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payment confirmation failed: ' . $e->getMessage(), [
                'registration_id' => $this->id,
                'stack_trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function failPayment($reason = null)
    {
        $this->update([
            'payment_status' => 'failed',
            'notes' => $this->notes ? $this->notes . "\n\nPayment failed: " . $reason : "Payment failed: " . $reason,
        ]);
    }

    public static function isAdmissionNumberUnique($admissionNumber)
    {
        return !self::where('admission_number', $admissionNumber)->exists();
    }
}