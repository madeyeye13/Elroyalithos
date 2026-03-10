<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BlogPost extends Model
{
    use HasFactory;

    // Option 1: Disable Laravel's automatic timestamps since you're using custom ones
    public $timestamps = false;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'content', 'featured_image', 'gallery_images',
        'author_id', 'author_name', 'author_avatar', 'author_bio',
        'category_id', 'tags',
        'meta_title', 'meta_description', 'meta_keywords', 'canonical_url', 'structured_data',
        'og_title', 'og_description', 'og_image', 'og_type',
        'twitter_card_type', 'twitter_title', 'twitter_description', 'twitter_image',
        'reading_time', 'word_count', 'readability_score',
        'status', 'published_at', 'scheduled_at',
        'is_featured', 'allows_comments', 'is_evergreen',
        'last_modified_at'
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'tags' => 'array',
        'meta_keywords' => 'array',
        'structured_data' => 'array',
        'search_rankings' => 'array',
        'published_at' => 'datetime',
        'scheduled_at' => 'datetime',
        'last_modified_at' => 'datetime',
        'is_featured' => 'boolean',
        'allows_comments' => 'boolean',
        'is_evergreen' => 'boolean',
        'views_count' => 'integer',
        'likes_count' => 'integer',
        'shares_count' => 'integer',
        'comments_count' => 'integer',
        'reading_time' => 'integer',
        'word_count' => 'integer',
    ];

    // Relationships
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(BlogCategory::class, 'category_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(BlogComment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->comments()->where('status', 'approved');
    }

    public function views(): HasMany
    {
        return $this->hasMany(BlogPostView::class);
    }

    // Scopes
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
                    ->where('published_at', '<=', now());
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }
    
    public function scopeByTag(Builder $query, string $tag): Builder
{
    return $query->where(function($q) use ($tag) {
        $q->whereJsonContains('tags', $tag)
          ->orWhere('tags', 'LIKE', "%{$tag}%");
    });
}


    public function scopeByCategory(Builder $query, $categorySlug): Builder
    {
        return $query->whereHas('category', function ($q) use ($categorySlug) {
            $q->where('slug', $categorySlug);
        });
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->whereFullText(['title', 'excerpt', 'content'], $search)
                    ->orWhere('title', 'LIKE', "%{$search}%")
                    ->orWhere('excerpt', 'LIKE', "%{$search}%");
    }

    public function scopePopular(Builder $query, int $days = 30): Builder
    {
        return $query->where('created_at', '>=', now()->subDays($days))
                    ->orderBy('views_count', 'desc');
    }

    public function scopeRecentlyPublished(Builder $query): Builder
    {
        return $query->published()->orderBy('published_at', 'desc');
    }

    // Accessors & Mutators
    public function getExcerptAttribute($value): string
    {
        return $value ?: Str::limit(strip_tags($this->content), 150);
    }
    
    public function getTagsArrayAttribute(): array
{
    if (is_array($this->tags)) {
        return $this->tags;
    }
    
    if (is_string($this->tags) && !empty($this->tags)) {
        return array_map('trim', explode(',', $this->tags));
    }
    
    return [];
}

    public function getReadingTimeAttribute($value): int
    {
        if ($value) return $value;
        
        $wordCount = $this->word_count ?: str_word_count(strip_tags($this->content));
        return max(1, ceil($wordCount / 200)); // Average reading speed: 200 words/minute
    }

    public function getMetaTitleAttribute($value): string
    {
        return $value ?: Str::limit($this->title, 60);
    }

    public function getMetaDescriptionAttribute($value): string
    {
        return $value ?: Str::limit($this->excerpt, 160);
    }

    public function getOgTitleAttribute($value): string
    {
        return $value ?: $this->title;
    }

    public function getOgDescriptionAttribute($value): string
    {
        return $value ?: $this->excerpt;
    }

    public function getTwitterTitleAttribute($value): string
    {
        return $value ?: $this->title;
    }

    public function getTwitterDescriptionAttribute($value): string
    {
        return $value ?: $this->excerpt;
    }

    public function getCanonicalUrlAttribute($value): string
    {
        return $value ?: url("/blog/{$this->slug}");
    }

    // Helper Methods
    public function isPublished(): bool
    {
        return $this->status === 'published' && 
               $this->published_at && 
               $this->published_at->isPast();
    }

    public function incrementViews(array $data = []): void
    {
        $this->increment('views_count');
        
        $this->views()->create([
            'ip_address' => $data['ip_address'] ?? request()->ip(),
            'user_agent' => $data['user_agent'] ?? request()->userAgent(),
            'referrer' => $data['referrer'] ?? request()->header('referer'),
            'utm_parameters' => $data['utm_parameters'] ?? $this->extractUtmParameters(),
            'viewed_at' => now(),
        ]);
    }

    public function generateStructuredData(): array
    {
        // Helper method to safely get keywords as string
        $keywords = $this->getKeywordsAsString();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->title,
            'description' => $this->meta_description,
            'image' => $this->featured_image ? url($this->featured_image) : null,
            'author' => [
                '@type' => 'Person',
                'name' => $this->author_name,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                ]
            ],
            'datePublished' => $this->published_at?->toISOString(),
            'dateModified' => $this->last_modified_at?->toISOString(),
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $this->canonical_url,
            ],
            'articleSection' => $this->category->name,
            'keywords' => $keywords,
            'wordCount' => $this->word_count,
            'timeRequired' => "PT{$this->reading_time}M",
        ];
    }

    /**
     * Get meta keywords as a comma-separated string
     */
    private function getKeywordsAsString(): ?string
    {
        if (empty($this->meta_keywords)) {
            return null;
        }

        // Handle the case where meta_keywords might be a string or array
        if (is_string($this->meta_keywords)) {
            // If it's already a string, return it
            return $this->meta_keywords;
        }

        // If it's an array, implode it
        if (is_array($this->meta_keywords)) {
            return implode(', ', $this->meta_keywords);
        }

        // Fallback: try to decode if it's JSON
        if (is_string($this->attributes['meta_keywords'] ?? null)) {
            $decoded = json_decode($this->attributes['meta_keywords'], true);
            if (is_array($decoded)) {
                return implode(', ', $decoded);
            }
        }

        return null;
    }

    public function getUrlAttribute(): string
    {
        return url("/blog/{$this->slug}");
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    private function extractUtmParameters(): ?array
    {
        $request = request();
        $utmParams = [];
        
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $param) {
            if ($request->has($param)) {
                $utmParams[$param] = $request->get($param);
            }
        }
        
        return empty($utmParams) ? null : $utmParams;
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->title);
            }
            
            if (empty($post->word_count)) {
                $post->word_count = str_word_count(strip_tags($post->content));
            }
            
            // Auto-set published_at when status is published but published_at is not set
            if ($post->status === 'published' && !$post->published_at) {
                $post->published_at = now();
            }
            
            $post->last_modified_at = now();
        });

        static::updating(function ($post) {
            if ($post->isDirty(['title', 'content', 'excerpt'])) {
                $post->last_modified_at = now();
                
                if ($post->isDirty('content')) {
                    $post->word_count = str_word_count(strip_tags($post->content));
                }
            }
            
            // Auto-set published_at when status changes to published
            if ($post->isDirty('status') && $post->status === 'published' && !$post->published_at) {
                $post->published_at = now();
            }
        });
    }
}