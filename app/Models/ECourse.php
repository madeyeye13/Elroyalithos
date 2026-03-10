<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;


class ECourse extends Model
{
    use HasFactory;

    protected $table = 'e_courses';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'extended_description',
        'instructor_name',
        'instructor_avatar',
        'course_image',
        'price',
        'currency',
        'original_price',
        'original_currency',
        'price_conversions',
        'rating',
        'rating_count',
        'total_duration',
        'is_active',
        'is_featured',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'seo_schema_markup',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'original_price' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'price_conversions' => 'array',
    ];

    protected $appends = [
        'formatted_price',
        'discount_percentage',
        'total_duration_formatted',
    ];

    // Supported currencies
    public const SUPPORTED_CURRENCIES = ['NGN', 'USD', 'GBP', 'EUR', 'GHS'];
    
    // Currency symbols
    public const CURRENCY_SYMBOLS = [
        'NGN' => '₦',
        'USD' => '$',
        'GBP' => '£',
        'EUR' => '€',
        'GHS' => '₵',
    ];

    // Automatically generate slug and SEO when creating/updating
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($course) {
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->title);
            }
            $course->generateSeoFields();
        });

        static::updating(function ($course) {
            if ($course->isDirty('title')) {
                if (empty($course->slug)) {
                    $course->slug = Str::slug($course->title);
                }
                // Regenerate SEO fields if title changed and SEO fields are empty
                if (empty($course->meta_title) || empty($course->meta_description)) {
                    $course->generateSeoFields();
                }
            }
        });
    }

    // Relationships
    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('order_index');
    }

    public function activeModules(): HasMany
    {
        return $this->modules()->where('is_active', true);
    }

    public function resources(): HasMany
    {
        return $this->hasMany(CourseResource::class)->orderBy('order_index');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CourseReview::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function completedEnrollments(): HasMany
    {
        return $this->enrollments()->where('payment_status', 'completed');
    }

    // Accessor methods
    public function getFormattedPriceAttribute(): string
    {
        $symbol = self::CURRENCY_SYMBOLS[$this->currency] ?? $this->currency;
        return $symbol . ' ' . number_format($this->price, $this->currency === 'NGN' ? 0 : 2);
    }

    public function getDiscountPercentageAttribute(): ?int
    {
        if ($this->original_price && $this->original_price > $this->price) {
            return round((($this->original_price - $this->price) / $this->original_price) * 100);
        }
        return null;
    }

    public function getTotalDurationFormattedAttribute(): string
    {
        $hours = floor($this->total_duration / 60);
        $minutes = $this->total_duration % 60;
        
        if ($hours > 0) {
            return $hours . 'h ' . $minutes . 'm';
        }
        return $minutes . 'm';
    }

    // Scope methods
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeBySlug($query, $slug)
    {
        return $query->where('slug', $slug);
    }

    public function scopeByCurrency($query, $currency)
    {
        return $query->where('currency', $currency);
    }

    // Helper methods
    public function updateRating()
    {
        $reviews = $this->approvedReviews;
        $this->rating_count = $reviews->count();
        $this->rating = $reviews->count() > 0 ? $reviews->avg('rating') : 0;
        $this->save();
    }

    public function calculateTotalDuration()
    {
        $this->total_duration = $this->modules()->sum('total_duration');
        $this->save();
    }

    public function isEnrolledBy($userId): bool
    {
        return $this->enrollments()
            ->where('user_id', $userId)
            ->where('payment_status', 'completed')
            ->exists();
    }

    // Currency conversion methods
    public function getPriceInCurrency($currency): ?float
    {
        if ($this->currency === $currency) {
            return $this->price;
        }

        if ($this->price_conversions && isset($this->price_conversions[$currency])) {
            return $this->price_conversions[$currency];
        }

        return null;
    }

    public function getFormattedPriceInCurrency($currency): string
    {
        $price = $this->getPriceInCurrency($currency);
        if ($price === null) {
            return 'Price not available';
        }

        $symbol = self::CURRENCY_SYMBOLS[$currency] ?? $currency;
        return $symbol . ' ' . number_format($price, in_array($currency, ['NGN', 'GHS']) ? 0 : 2);
    }

    public function updatePriceConversions(array $exchangeRates)
    {
        $conversions = [];
        $baseCurrency = $this->currency;

        foreach (self::SUPPORTED_CURRENCIES as $currency) {
            if ($currency !== $baseCurrency) {
                $rate = $exchangeRates["{$baseCurrency}_{$currency}"] ?? null;
                if ($rate) {
                    $conversions[$currency] = round($this->price * $rate, 2);
                }
            }
        }

        $this->price_conversions = $conversions;
        $this->save();
    }


    public static function fetchExchangeRates(): array
    {
        $apiKey = config('services.exchange_api.key');
        $baseCurrency = 'NGN';
        
        if (!$apiKey) {
            throw new \Exception('ExchangeAPI key not configured');
        }

        $response = Http::get("https://v6.exchangerate-api.com/v6/{$apiKey}/latest/{$baseCurrency}");

        if (!$response->successful()) {
            throw new \Exception('Failed to fetch exchange rates from API');
        }

        $data = $response->json();
        
        if ($data['result'] !== 'success') {
            throw new \Exception('Exchange API returned an error: ' . ($data['error-type'] ?? 'Unknown error'));
        }

        $rates = $data['conversion_rates'];
        $exchangeRates = [];

        foreach (self::SUPPORTED_CURRENCIES as $currency) {
            if ($currency !== $baseCurrency && isset($rates[$currency])) {
                $exchangeRates["{$baseCurrency}_{$currency}"] = $rates[$currency];
            }
        }

        return $exchangeRates;
    }





    // SEO Generation
    public function generateSeoFields()
    {
        if (empty($this->meta_title)) {
            $this->meta_title = $this->title . ' - El Royalithos Catering Institution';
        }

        if (empty($this->meta_description)) {
            $description = Str::limit(strip_tags($this->description), 120);
            $this->meta_description = "Master {$this->title} with El Royalithos Catering Institution. {$description} Professional culinary training by expert chefs.";
        }

        if (empty($this->meta_keywords)) {
            $keywords = [
                strtolower($this->title),
                'catering course',
                'culinary training',
                'el royalithos',
                'professional cooking',
                'chef training',
                strtolower($this->instructor_name),
            ];
            $this->meta_keywords = implode(', ', $keywords);
        }

        $this->generateSchemaMarkup();
    }

    public function generateSchemaMarkup()
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $this->title,
            'description' => strip_tags($this->description),
            'provider' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'url' => config('app.url')
            ],
            'instructor' => [
                '@type' => 'Person',
                'name' => $this->instructor_name,
                'affiliation' => 'El Royalithos Catering Institution'
            ],

            'courseMode' => 'online',
            'educationalLevel' => 'Professional',
            'audience' => 'Culinary professionals and enthusiasts',


            'offers' => [
                '@type' => 'Offer',
                'price' => $this->price,
                'priceCurrency' => $this->currency,
                'availability' => 'https://schema.org/InStock'
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => $this->rating,
                'reviewCount' => $this->rating_count,
                'bestRating' => 5,
                'worstRating' => 1
            ],
            'educationalLevel' => 'Beginner to Advanced',
            'timeRequired' => 'PT' . $this->total_duration . 'M',
            'url' => route('courses.show', $this->slug)
        ];

        if ($this->course_image) {
            $schema['image'] = asset($this->course_image);
        }

        $this->seo_schema_markup = json_encode($schema);
    }

    // Get SEO schema markup for rendering
    public function getSeoSchemaMarkup(): string
    {
        if (empty($this->seo_schema_markup)) {
            $this->generateSchemaMarkup();
            $this->save();
        }

        return $this->seo_schema_markup;
    }
}
