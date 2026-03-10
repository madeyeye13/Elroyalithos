<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'exchange_rate',
        'countries',
        'is_active',
        'is_default'
    ];

    protected $casts = [
        'countries' => 'array',
        'is_active' => 'boolean',
        'is_default' => 'boolean',
        'exchange_rate' => 'decimal:8'
    ];

    // Relationships
    public function coursePrices()
    {
        return $this->hasMany(CoursePrice::class);
    }

    public function registrations()
    {
        return $this->hasMany(CourseRegistration::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }

    // Methods
    public static function getDefault()
    {
        return self::where('is_default', true)->first() ?? self::where('code', 'NGN')->first();
    }

    public static function getByCountry($countryCode)
    {
        return self::active()
            ->whereJsonContains('countries', strtoupper($countryCode))
            ->first();
    }

    public function formatPrice($amount)
    {
        return $this->symbol . number_format($amount, 0);
    }
}