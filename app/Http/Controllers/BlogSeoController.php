<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;

class BlogSeoController extends Controller
{
    /**
     * Get SEO data for blog index page
     */
    public function getIndexSeoData(Request $request): array
    {
        $seoData = [
            'title' => config('app.name') . ' Blog - Expert Insights & Tutorials',
            'description' => 'Discover expert insights, tutorials, and industry news on our blog. Stay updated with the latest trends and practical tips.',
            'keywords' => [
                'blog',
                'tutorials',
                'expert insights',
                'industry news',
                'how to guides',
                'best practices',
                'tips and tricks'
            ],
            'canonical_url' => url('/blog'),
            'og_title' => 'Expert Blog - Insights & Tutorials',
            'og_description' => 'Discover expert insights, tutorials, and industry news. Stay updated with practical tips and best practices.',
            'og_image' => asset('images/blog-og-image.jpg'),
            'og_type' => 'website',
            'twitter_card' => 'summary_large_image',
            'twitter_title' => 'Expert Blog - Insights & Tutorials',
            'twitter_description' => 'Discover expert insights and tutorials. Stay updated with practical tips.',
            'twitter_image' => asset('images/blog-twitter-image.jpg'),
        ];

        // Add category-specific SEO if filtering by category
        if ($request->filled('category')) {
            $category = BlogCategory::where('slug', $request->category)->first();
            if ($category) {
                $seoData['title'] = $category->name . ' - ' . config('app.name') . ' Blog';
                $seoData['description'] = "Explore our {$category->name} articles. " . ($category->description ?: 'Expert insights and practical tips.');
                $seoData['canonical_url'] = url("/blog?category={$category->slug}");
            }
        }

        // Add search-specific SEO if searching
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $seoData['title'] = "Search Results for '{$searchTerm}' - " . config('app.name') . ' Blog';
            $seoData['description'] = "Find articles about {$searchTerm}. Expert insights and practical tips.";
            $seoData['canonical_url'] = url("/blog?search=" . urlencode($searchTerm));
        }

        return $seoData;
    }

    /**
     * Get SEO data for individual blog post
     */
    public function getPostSeoData(BlogPost $post): array
    {
        $structuredData = $post->generateStructuredData();

        return [
            'title' => $post->meta_title ?: $post->title,
            'description' => $post->meta_description ?: $post->excerpt,
            'keywords' => $this->getPostKeywords($post),
            'canonical_url' => $post->canonical_url,
            'og_title' => $post->og_title ?: $post->title,
            'og_description' => $post->og_description ?: $post->excerpt,
            'og_image' => self::storageUrl($post->og_image ?: $post->featured_image) ?? asset('images/default-og-image.jpg'),
            'og_type' => $post->og_type,
            'twitter_card' => $post->twitter_card_type,
            'twitter_title' => $post->twitter_title ?: $post->title,
            'twitter_description' => $post->twitter_description ?: $post->excerpt,
            'twitter_image' => self::storageUrl($post->twitter_image ?: $post->featured_image) ?? asset('images/default-twitter-image.jpg'),
            'structured_data' => $structuredData,
            'published_time' => $post->published_at?->toISOString(),
            'modified_time' => $post->last_modified_at?->toISOString(),
            'author' => $post->author_name,
            'section' => $post->category->name,
            'reading_time' => $post->reading_time,
        ];
    }

    /**
     * Get SEO data for category page
     */
    public function getCategorySeoData(BlogCategory $category): array
    {
        $postCount = $category->publishedPosts()->count();
        
        return [
            'title' => $category->name . ' - ' . config('app.name') . ' Blog',
            'description' => $category->description ?: "Explore our {$category->name} articles with expert insights and practical tips. {$postCount} articles available.",
            'keywords' => $this->generateCategoryKeywords($category),
            'canonical_url' => url("/blog/category/{$category->slug}"),
            'og_title' => $category->name . ' Articles',
            'og_description' => $category->description ?: "Discover {$category->name} articles with expert insights.",
            'og_image' => asset('images/category-og-image.jpg'),
            'og_type' => 'website',
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $category->name . ' Articles',
            'twitter_description' => "Discover {$category->name} articles with expert insights.",
            'twitter_image' => asset('images/category-twitter-image.jpg'),
        ];
    }

    /**
     * Generate dynamic breadcrumbs for blog pages
     */
    public function getBreadcrumbs(Request $request, ?BlogPost $post = null, ?BlogCategory $category = null): array
    {
        $breadcrumbs = [
            ['title' => 'Home', 'url' => url('/')],
            ['title' => 'Blog', 'url' => url('/blog')],
        ];

        if ($category) {
            $breadcrumbs[] = [
                'title' => $category->name,
                'url' => url("/blog/category/{$category->slug}"),
                'current' => !$post
            ];
        }

        if ($post) {
            if (!$category) {
                $breadcrumbs[] = [
                    'title' => $post->category->name,
                    'url' => url("/blog/category/{$post->category->slug}")
                ];
            }
            
            $breadcrumbs[] = [
                'title' => $post->title,
                'url' => url("/blog/{$post->slug}"),
                'current' => true
            ];
        }

        return $breadcrumbs;
    }

    /**
     * Generate FAQ schema for blog posts
     */
    public function generateFaqSchema(BlogPost $post): ?array
    {
        // Extract potential FAQ from content
        $content = strip_tags($post->content);
        $questions = [];
        
        // Simple pattern matching for FAQ-style content
        if (preg_match_all('/(?:Q:|Question:|What|How|Why|When|Where)([^?]*\?)\s*(?:A:|Answer:)?\s*([^.]*\.)/i', $content, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                if (count($questions) >= 5) break; // Limit to 5 FAQs
                
                $questions[] = [
                    '@type' => 'Question',
                    'name' => trim($match[1]) . '?',
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => trim($match[2]) . '.'
                    ]
                ];
            }
        }

        if (empty($questions)) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $questions
        ];
    }

    /**
     * Generate HowTo schema for tutorial posts
     */
    public function generateHowToSchema(BlogPost $post): ?array
    {
        $content = strip_tags($post->content);
        
        // Check if this looks like a how-to article
        if (!preg_match('/(?:how to|step|tutorial|guide)/i', $post->title . ' ' . $content)) {
            return null;
        }

        // Extract steps from content
        $steps = [];
        if (preg_match_all('/(?:Step\s*\d+:|^\d+\.)\s*([^.]+\.)/im', $content, $matches)) {
            foreach ($matches[1] as $index => $step) {
                if (count($steps) >= 10) break; // Limit to 10 steps
                
                $steps[] = [
                    '@type' => 'HowToStep',
                    'position' => $index + 1,
                    'name' => 'Step ' . ($index + 1),
                    'text' => trim($step)
                ];
            }
        }

        if (empty($steps)) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'HowTo',
            'name' => $post->title,
            'description' => $post->excerpt,
            'image' => $post->featured_image ? asset($post->featured_image) : null,
            'estimatedCost' => [
                '@type' => 'MonetaryAmount',
                'currency' => 'USD',
                'value' => '0'
            ],
            'supply' => [],
            'tool' => [],
            'step' => $steps,
            'totalTime' => "PT{$post->reading_time}M"
        ];
    }

    /**
     * Get related articles for current post
     */
    public function getRelatedArticles(BlogPost $post, int $limit = 4): array
    {
        $postTags = $this->getPostTags($post);
        
        $related = BlogPost::with(['category'])
            ->published()
            ->where('id', '!=', $post->id)
            ->where(function($query) use ($post, $postTags) {
                $query->where('category_id', $post->category_id);
                
                // Only add tag matching if we have valid tags
                if (!empty($postTags)) {
                    $query->orWhere(function($q) use ($postTags) {
                        foreach ($postTags as $tag) {
                            $q->orWhereJsonContains('tags', $tag);
                        }
                    });
                }
            })
            ->orderBy('views_count', 'desc')
            ->limit($limit)
            ->get();

        return $related->map(function($article) {
            return [
                'title' => $article->title,
                'url' => url("/blog/{$article->slug}"),
                'excerpt' => $article->excerpt,
                'category' => $article->category->name,
                'reading_time' => $article->reading_time,
                'featured_image' => $article->featured_image ? asset($article->featured_image) : null,
            ];
        })->toArray();
    }

    /**
     * Safely get post tags as array
     */
    private function getPostTags(BlogPost $post): array
    {
        if (empty($post->tags)) {
            return [];
        }

        // Handle the case where tags might be a string or array
        if (is_array($post->tags)) {
            return $post->tags;
        }

        // If it's a string, try to decode as JSON
        if (is_string($post->tags)) {
            $decoded = json_decode($post->tags, true);
            if (is_array($decoded)) {
                return $decoded;
            }
            
            // If it's a comma-separated string, split it
            return array_map('trim', explode(',', $post->tags));
        }

        return [];
    }

    /**
     * Safely get post keywords as array
     */
    private function getPostKeywords(BlogPost $post): array
    {
        if (empty($post->meta_keywords)) {
            return [];
        }

        // Handle the case where meta_keywords might be a string or array
        if (is_array($post->meta_keywords)) {
            return $post->meta_keywords;
        }

        // If it's a string, try to decode as JSON
        if (is_string($post->meta_keywords)) {
            $decoded = json_decode($post->meta_keywords, true);
            if (is_array($decoded)) {
                return $decoded;
            }
            
            // If it's a comma-separated string, split it
            return array_map('trim', explode(',', $post->meta_keywords));
        }

        return [];
    }

    /**
     * Generate category-specific keywords
     */
    private function generateCategoryKeywords(BlogCategory $category): array
    {
        $baseKeywords = [
            strtolower($category->name),
            $category->name . ' articles',
            $category->name . ' blog',
            $category->name . ' tips',
            $category->name . ' guide',
            'best ' . strtolower($category->name),
            strtolower($category->name) . ' tutorial',
            strtolower($category->name) . ' best practices',
        ];

        return array_slice($baseKeywords, 0, 10);
    }

    /**
     * Register SEO view composers
     */
    public static function registerViewComposers(): void
    {
        // Blog index SEO
        View::composer(['blog.index', 'blog'], function ($view) {
            $controller = new self();
            $seoData = $controller->getIndexSeoData(request());
            $view->with('seo', $seoData);
        });

        // Blog post SEO
        View::composer(['blog.show', 'blog-show'], function ($view) {
            if ($view->offsetExists('post')) {
                $controller = new self();
                $post = $view->offsetGet('post');
                $seoData = $controller->getPostSeoData($post);
                $breadcrumbs = $controller->getBreadcrumbs(request(), $post);
                $faqSchema = $controller->generateFaqSchema($post);
                $howToSchema = $controller->generateHowToSchema($post);
                $relatedArticles = $controller->getRelatedArticles($post);
                
                $view->with([
                    'seo' => $seoData,
                    'breadcrumbs' => $breadcrumbs,
                    'faqSchema' => $faqSchema,
                    'howToSchema' => $howToSchema,
                    'relatedArticles' => $relatedArticles,
                ]);
            }
        });

        // Category page SEO
        View::composer('blog.category', function ($view) {
            if ($view->offsetExists('category')) {
                $controller = new self();
                $category = $view->offsetGet('category');
                $seoData = $controller->getCategorySeoData($category);
                $breadcrumbs = $controller->getBreadcrumbs(request(), null, $category);
                
                $view->with([
                    'seo' => $seoData,
                    'breadcrumbs' => $breadcrumbs,
                ]);
            }
        });
    }

    /**
     * Full URL for an uploaded file (stored on the public disk, served from /storage/...).
     * Leaves full http(s) URLs untouched.
     */
    private static function storageUrl(?string $path): ?string
    {
        if (!$path) {
            return null;
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return asset('storage/' . ltrim(preg_replace('#^/?storage/#', '', $path), '/'));
    }
}
