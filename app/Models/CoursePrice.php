<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoursePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'currency_id',
        'course_fee',
        'discounted_price',
        'registration_fee',
        'uniform_fee',
        'premium_package_fee',
        'premium_discounted_price',
        'premium_hostel_fee',
        'hostel_fee',
        'is_active'
    ];

    protected $casts = [
        'course_fee' => 'decimal:2',
        'discounted_price' => 'decimal:2',
        'registration_fee' => 'decimal:2',
        'uniform_fee' => 'decimal:2',
        'premium_package_fee' => 'decimal:2',
        'premium_discounted_price' => 'decimal:2',
        'premium_hostel_fee' => 'decimal:2',
        'hostel_fee' => 'decimal:2',
        'is_active' => 'boolean'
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

    // Basic Package Methods
    public function getHasDiscountAttribute()
    {
        return $this->discounted_price > 0 && $this->discounted_price < $this->course_fee;
    }

    public function getEffectivePriceAttribute()
    {
        return $this->has_discount ? $this->discounted_price : $this->course_fee;
    }

    public function getTotalFeeAttribute()
    {
        return $this->effective_price + $this->registration_fee + ($this->uniform_fee ?? 0);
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

    // Premium Package Methods
    public function getHasPremiumDiscountAttribute()
    {
        return $this->premium_discounted_price > 0 && $this->premium_discounted_price < $this->premium_package_fee;
    }

    public function getEffectivePremiumPriceAttribute()
    {
        return $this->has_premium_discount ? $this->premium_discounted_price : $this->premium_package_fee;
    }

    public function getPremiumTotalAttribute()
    {
        return $this->effective_premium_price;
    }

    public function getPremiumWithHostelAttribute()
    {
        return $this->premium_total + ($this->premium_hostel_fee ?? 0);
    }

    public function getPremiumUpfrontAmountAttribute()
    {
        return round($this->premium_total * 0.7, 2);
    }

    public function getPremiumUpfrontWithHostelAttribute()
    {
        return round($this->premium_with_hostel * 0.7, 2);
    }

    // Basic Package Formatted Methods
    public function getFormattedCourseFeeAttribute()
    {
        return $this->currency->formatPrice($this->course_fee);
    }

    public function getFormattedEffectivePriceAttribute()
    {
        return $this->currency->formatPrice($this->effective_price);
    }

    public function getFormattedTotalFeeAttribute()
    {
        return $this->currency->formatPrice($this->total_fee);
    }

    public function getFormattedRegistrationFeeAttribute()
    {
        return $this->currency->formatPrice($this->registration_fee);
    }

    public function getFormattedHostelFeeAttribute()
    {
        return $this->hostel_fee ? $this->currency->formatPrice($this->hostel_fee) : null;
    }

    // Premium Package Formatted Methods
    public function getFormattedPremiumPackageFeeAttribute()
    {
        return $this->currency->formatPrice($this->premium_package_fee);
    }

    public function getFormattedEffectivePremiumPriceAttribute()
    {
        return $this->currency->formatPrice($this->effective_premium_price);
    }

    public function getFormattedPremiumTotalAttribute()
    {
        return $this->currency->formatPrice($this->premium_total);
    }

    public function getFormattedPremiumHostelFeeAttribute()
    {
        return $this->premium_hostel_fee ? $this->currency->formatPrice($this->premium_hostel_fee) : null;
    }

    // Package comparison methods
    public function getPremiumSavingsAttribute()
    {
        $basicWithExtras = $this->total_fee;
        
        // Estimate additional costs for basic package
        $estimatedCertificateCost = $this->course_fee * 0.1; // 10% of course fee
        $estimatedIngredientsCost = $this->course_fee * 0.2; // 20% of course fee
        $basicWithExtras += $estimatedCertificateCost + $estimatedIngredientsCost;
        
        $premiumTotal = $this->premium_total;
        
        if ($basicWithExtras > $premiumTotal) {
            $savings = $basicWithExtras - $premiumTotal;
            return [
                'has_savings' => true,
                'amount' => $savings,
                'formatted' => $this->currency->formatPrice($savings),
                'percentage' => round(($savings / $basicWithExtras) * 100)
            ];
        }
        
        return ['has_savings' => false];
    }
}