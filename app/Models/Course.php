<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Services\ImageOptimizationService;
use Illuminate\Support\Facades\Log;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'image',
        'optimized_images',
        'outline',
        'duration_weeks',
        // Basic package pricing (course fee + registration fee)
        'course_fee', 
        'registration_fee',
        // Premium package pricing (all-inclusive except hostel)
        'premium_package_fee',
        'premium_discounted_price',
        // Legacy fields for backward compatibility
        'discounted_price',
        'hostel_fee',
        'premium_hostel_fee', // NEW: for premium package
        'has_certificate',
        'has_hostel_option',
        'is_active',
        'is_featured',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'og_image',
        'canonical_url',
        'schema_markup',
    ];

    protected $casts = [
        'outline' => 'array',
        'schema_markup' => 'array',
        'optimized_images' => 'array',
        'course_fee' => 'decimal:2',
        'registration_fee' => 'decimal:2',
        'premium_package_fee' => 'decimal:2',
        'premium_discounted_price' => 'decimal:2', // NEW
        'premium_hostel_fee' => 'decimal:2', // NEW
        'discounted_price' => 'decimal:2',
        'hostel_fee' => 'decimal:2',
        'has_certificate' => 'boolean',
        'has_hostel_option' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    // Relationships
    public function registrations()
    {
        return $this->hasMany(CourseRegistration::class);
    }

    public function coursePrices()
    {
        return $this->hasMany(CoursePrice::class);
    }

    // Get pricing packages for current currency
    public function getPricingPackages($currencyId = null)
{
    if (!$currencyId) {
        $currencyId = session('currency_id') ?? Currency::getDefault()->id;
    }

    $coursePrice = $this->coursePrices()
        ->where('currency_id', $currencyId)
        ->where('is_active', true)
        ->first();

    $currency = Currency::find($currencyId) ?? Currency::getDefault();

    // If no specific currency pricing found, fall back to course model values
    if (!$coursePrice) {
        $coursePrice = (object) [
            'course_fee' => $this->course_fee,
            'registration_fee' => $this->registration_fee,
            'premium_package_fee' => $this->premium_package_fee,
            'hostel_fee' => $this->hostel_fee,
            'discounted_price' => $this->discounted_price ?? 0,
            // FIX: Use the Course model's premium_discounted_price field
            'premium_discounted_price' => $this->premium_discounted_price ?? 0,
            'has_discount' => ($this->discounted_price ?? 0) > 0 && ($this->discounted_price ?? 0) < $this->course_fee,
            // FIX: Check if Course model has premium discount
            'has_premium_discount' => ($this->premium_discounted_price ?? 0) > 0 && ($this->premium_discounted_price ?? 0) < $this->premium_package_fee
        ];
    } else {
        // Check for discounts in CoursePrice model
        $coursePrice->has_discount = ($coursePrice->discounted_price ?? 0) > 0 && $coursePrice->discounted_price < $coursePrice->course_fee;
        $coursePrice->has_premium_discount = ($coursePrice->premium_discounted_price ?? 0) > 0 && $coursePrice->premium_discounted_price < $coursePrice->premium_package_fee;
    }

    // Basic Package: Course Fee + Registration Fee (with discount support)
    $effectiveCourseFee = $coursePrice->has_discount ? $coursePrice->discounted_price : $coursePrice->course_fee;
    $basicTotal = $effectiveCourseFee + $coursePrice->registration_fee;
    
    $basicPackage = [
        'type' => 'basic',
        'name' => 'Basic Package',
        'course_fee' => $coursePrice->course_fee,
        'discounted_price' => $coursePrice->discounted_price ?? 0,
        'effective_course_fee' => $effectiveCourseFee,
        'registration_fee' => $coursePrice->registration_fee,
        'total' => $basicTotal,
        'has_discount' => $coursePrice->has_discount,
        'includes' => [
            'Registration fee',
            'Course tuition',
            'Uniform',
            'Kitchen safety shoes',
            'Notebook'
        ],
        'excludes' => [
            'Ingredients for practicals',
            'Certificate',
            'Hostel accommodation'
        ],
        'note' => 'Certificate and practical ingredients are additional costs'
    ];

    // Premium Package: All-inclusive except hostel (with discount support)
    $effectivePremiumFee = $coursePrice->has_premium_discount ? ($coursePrice->premium_discounted_price ?? $coursePrice->premium_package_fee) : $coursePrice->premium_package_fee;
    
    $premiumPackage = [
        'type' => 'premium',
        'name' => 'Premium All-Inclusive Package',
        'package_fee' => $coursePrice->premium_package_fee,
        'discounted_price' => $coursePrice->premium_discounted_price ?? 0,
        'total' => $effectivePremiumFee,
        'has_discount' => $coursePrice->has_premium_discount,
        'includes' => [
            'Course tuition',
            'Registration fee',
            'Uniform',
            'Kitchen safety shoes',
            'Notebook',
            'Ingredients for practicals',
            'Certificate'
        ],
        'excludes' => [
            'Hostel accommodation'
        ],
        'note' => 'Everything included except hostel'
    ];

    // Add hostel option for both packages
    $hostelFee = $coursePrice->hostel_fee ?? 0;
    
    return [
        'basic' => $basicPackage,
        'premium' => $premiumPackage,
        'hostel_fee' => $hostelFee,
        'currency' => $currency,
        'currency_code' => $currency->code,
        'currency_symbol' => $currency->symbol,
    ];
}

    // Calculate total price for a specific package configuration
    public function calculatePackagePrice($packageType, $includeHostel = false, $upfrontOnly = false, $currencyId = null)
    {
        $packages = $this->getPricingPackages($currencyId);
        
        $baseTotal = $packages[$packageType]['total'];
        
        if ($includeHostel && $packages['hostel_fee']) {
            $baseTotal += $packages['hostel_fee'];
        }
        
        if ($upfrontOnly) {
            $baseTotal = round($baseTotal * 0.7, 2);
        }
        
        return $baseTotal;
    }

    // Get formatted price for a package
    public function getFormattedPackagePrice($packageType, $includeHostel = false, $upfrontOnly = false, $currencyId = null)
    {
        $packages = $this->getPricingPackages($currencyId);
        $total = $this->calculatePackagePrice($packageType, $includeHostel, $upfrontOnly, $currencyId);
        
        return $packages['currency']->formatPrice($total);
    }

    // Get savings comparison between basic and premium
    public function getPremiumSavings($currencyId = null)
    {
        $packages = $this->getPricingPackages($currencyId);
        
        // Estimate what basic + extras would cost
        $basicWithExtras = $packages['basic']['total'];
        // Add estimated costs for certificate and ingredients
        $estimatedCertificateCost = $packages['basic']['course_fee'] * 0.1; // 10% of course fee
        $estimatedIngredientsCost = $packages['basic']['course_fee'] * 0.2; // 20% of course fee
        $basicWithExtras += $estimatedCertificateCost + $estimatedIngredientsCost;
        
        $premiumTotal = $packages['premium']['total'];
        
        if ($basicWithExtras > $premiumTotal) {
            $savings = $basicWithExtras - $premiumTotal;
            return [
                'has_savings' => true,
                'amount' => $savings,
                'formatted' => $packages['currency']->formatPrice($savings),
                'percentage' => round(($savings / $basicWithExtras) * 100)
            ];
        }
        
        return ['has_savings' => false];
    }

    // Backward compatibility methods
    public function getPriceForCurrency($currencyId = null)
    {
        if (!$currencyId) {
            $currencyId = session('currency_id') ?? Currency::getDefault()->id;
        }

        $coursePrice = $this->coursePrices()
            ->where('currency_id', $currencyId)
            ->where('is_active', true)
            ->first();

        if (!$coursePrice) {
            $ngnCurrency = Currency::where('code', 'NGN')->first();
            $coursePrice = $this->coursePrices()
                ->where('currency_id', $ngnCurrency->id)
                ->where('is_active', true)
                ->first();
        }

        if (!$coursePrice) {
            $currency = Currency::find($currencyId) ?? Currency::getDefault();
            return (object) [
                'course_fee' => $this->course_fee,
                'registration_fee' => $this->registration_fee,
                'premium_package_fee' => $this->premium_package_fee,
                'hostel_fee' => $this->hostel_fee,
                'currency' => $currency,
                'basic_total' => $this->course_fee + $this->registration_fee,
                'premium_total' => $this->premium_package_fee,
            ];
        }

        return $coursePrice;
    }

    // Updated price calculation methods to use current currency
    public function getHasDiscountAttribute()
    {
        $pricing = $this->getPriceForCurrency();
        return $pricing->has_discount ?? ($this->discounted_price > 0 && $this->discounted_price < $this->course_fee);
    }

    // Updated price calculation methods for basic package (backward compatibility)
    public function getEffectivePriceAttribute()
    {
        $pricing = $this->getPriceForCurrency();
        return $pricing->course_fee ?? $this->course_fee;
    }

    public function getTotalFeeAttribute()
    {
        $pricing = $this->getPriceForCurrency();
        return ($pricing->course_fee ?? $this->course_fee) + ($pricing->registration_fee ?? $this->registration_fee);
    }

    public function getTotalWithHostelAttribute()
    {
        return $this->total_fee + ($this->hostel_fee ?? 0);
    }

    public function getUpfrontAmountAttribute()
    {
        return round($this->total_fee * 0.7, 2);
    }

    public function getUpfrontWithHostelAttribute()
    {
        return round($this->total_with_hostel * 0.7, 2);
    }

    // Formatted price accessors with currency awareness
    public function getFormattedCourseFeeAttribute()
    {
        $pricing = $this->getPriceForCurrency();
        $currency = $pricing->currency ?? Currency::getDefault();
        $amount = $pricing->course_fee ?? $this->course_fee;
        return $currency->formatPrice($amount);
    }

    public function getFormattedRegistrationFeeAttribute()
    {
        $pricing = $this->getPriceForCurrency();
        $currency = $pricing->currency ?? Currency::getDefault();
        $amount = $pricing->registration_fee ?? $this->registration_fee;
        return $currency->formatPrice($amount);
    }

    public function getFormattedPremiumPackageFeeAttribute()
    {
        $pricing = $this->getPriceForCurrency();
        $currency = $pricing->currency ?? Currency::getDefault();
        $amount = $pricing->premium_package_fee ?? $this->premium_package_fee;
        return $currency->formatPrice($amount);
    }

    public function getFormattedHostelFeeAttribute()
    {
        $pricing = $this->getPriceForCurrency();
        $currency = $pricing->currency ?? Currency::getDefault();
        $amount = $pricing->hostel_fee ?? $this->hostel_fee;
        return $amount ? $currency->formatPrice($amount) : null;
    }

    public function getFormattedTotalFeeAttribute()
    {
        $pricing = $this->getPriceForCurrency();
        $currency = $pricing->currency ?? Currency::getDefault();
        return $currency->formatPrice($this->total_fee);
    }

    public function getCurrentCurrency()
    {
        $currencyId = session('currency_id') ?? Currency::getDefault()->id;
        return Currency::find($currencyId);
    }

    // Keep all existing methods (boot, scopes, SEO methods, etc.)
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->title);
            }
        });

        static::updating(function ($course) {
            if ($course->isDirty('title') && empty($course->slug)) {
                $course->slug = Str::slug($course->title);
            }

            if ($course->isDirty('image') && $course->image) {
                $optimizationService = new ImageOptimizationService();
                try {
                    $optimizedImages = $optimizationService->optimizeImage($course->image, 'courses');
                    $course->optimized_images = $optimizedImages;
                } catch (\Exception $e) {
                    Log::error('Image optimization failed: ' . $e->getMessage());
                }
            }
        });

        static::created(function ($course) {
            if ($course->image) {
                $optimizationService = new ImageOptimizationService();
                try {
                    $optimizedImages = $optimizationService->optimizeImage($course->image, 'courses');
                    $course->update(['optimized_images' => $optimizedImages]);
                } catch (\Exception $e) {
                    Log::error('Image optimization failed: ' . $e->getMessage());
                }
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Add method to get responsive image HTML
    public function getResponsiveImageHtml(string $cssClasses = 'w-full h-full object-cover', string $alt = null): string
    {
        $alt = $alt ?: $this->title;
        
        if (!$this->image) {
            return "<img src=\"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400&h=300&fit=crop&crop=center\" 
                         alt=\"{$alt}\" 
                         class=\"{$cssClasses}\" 
                         loading=\"lazy\">";
        }

        $optimizationService = new ImageOptimizationService();
        return $optimizationService->generateResponsiveImageHtml(
            $this->image,
            $alt,
            $cssClasses
        );
    }

    // Method to get specific optimized image
    public function getOptimizedImage(string $size = 'thumbnail', string $format = 'webp'): ?string
    {
        if (!$this->optimized_images || !isset($this->optimized_images[$size][$format])) {
            return null;
        }

        return asset('storage/' . $this->optimized_images[$size][$format]);
    }

    // Keep all existing SEO and image methods...
    public function getMetaTitleAttribute($value)
    {
        return $value ?: $this->title . ' - Professional Course | Catering Academy';
    }

    public function getMetaDescriptionAttribute($value)
    {
        return $value ?: Str::limit($this->description, 155);
    }

    public function generateSchemaMarkup()
    {
        $packages = $this->getPricingPackages();
        $currency = $packages['currency'];
        
        $offers = [
            [
                '@type' => 'Offer',
                'name' => $packages['basic']['name'],
                'price' => $packages['basic']['total'],
                'priceCurrency' => $currency->code,
            ],
            [
                '@type' => 'Offer', 
                'name' => $packages['premium']['name'],
                'price' => $packages['premium']['total'],
                'priceCurrency' => $currency->code,
            ]
        ];

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $this->title,
            'description' => $this->short_description ?: Str::limit($this->description, 200),
            'provider' => [
                '@type' => 'Organization',
                'name' => 'Catering Academy',
            ],
            'courseMode' => 'blended',
            'timeRequired' => 'P' . $this->duration_weeks . 'W',
            'offers' => $offers,
            'hasCourseInstance' => [
                '@type' => 'CourseInstance',
                'courseMode' => 'blended',
            ],
            'educationalCredentialAwarded' => 'Certificate of Completion',
        ];
    }


    // SEO Helper Methods
    public function updateSeoFields(array $seoData)
    {
        $this->update([
            'meta_title' => $seoData['meta_title'] ?? null,
            'meta_description' => $seoData['meta_description'] ?? null,
            'meta_keywords' => $seoData['meta_keywords'] ?? null,
            'og_title' => $seoData['og_title'] ?? null,
            'og_description' => $seoData['og_description'] ?? null,
            'og_image' => $seoData['og_image'] ?? null,
            'canonical_url' => $seoData['canonical_url'] ?? null,
        ]);
    }
}