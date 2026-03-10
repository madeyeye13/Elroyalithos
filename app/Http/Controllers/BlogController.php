<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\Response;

class BlogController extends Controller
{
    /**
     * Display the blog index page
     */
    public function index(Request $request): View
    {
        $query = BlogPost::with(['category', 'author'])
            ->published()
            ->recentlyPublished();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        // Tag filter
        if ($request->filled('tag')) {
    $query->byTag($request->tag); // Use the new scope
}

        $posts = $query->paginate(12);
        
        // Get featured posts for sidebar/header
        $featuredPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->featured()
            ->limit(5)
            ->get();

        // Get popular posts
        $popularPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->popular(30)
            ->limit(5)
            ->get();

        // Get all categories for navigation
        $categories = BlogCategory::active()
            ->withCount('publishedPosts')
            ->orderBy('sort_order')
            ->get();

        // Get all tags for filter
        $allTags = BlogPost::published()
            ->whereNotNull('tags')
            ->pluck('tags')
            ->flatten()
            ->unique()
            ->sort()
            ->values();

        return view('blog.index', compact(
            'posts',
            'featuredPosts',
            'popularPosts',
            'categories',
            'allTags'
        ));
    }

    /**
     * Display a single blog post
     */
    public function show(string $slug, Request $request): View
    {
        $post = BlogPost::with([
            'category', 
            'author', 
            'approvedComments' => function($query) {
                // Only load top-level comments (parent_id is null)
                $query->whereNull('parent_id')
                    ->with(['replies' => function($replyQuery) {
                        // Load approved replies ordered by creation date
                        $replyQuery->where('status', 'approved')
                                    ->orderBy('created_at', 'asc');
                    }])
                    ->orderBy('created_at', 'desc');
            }
        ])
        ->where('slug', $slug)
        ->published()
        ->firstOrFail();

        // Increment views
        $post->incrementViews([
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referrer' => $request->header('referer'),
            'utm_parameters' => $this->extractUtmParameters($request),
        ]);

        // Get related posts
        $relatedPosts = BlogPost::with(['category', 'author'])
            ->published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->limit(4)
            ->get();

        // Get next and previous posts
        $nextPost = BlogPost::published()
            ->where('published_at', '>', $post->published_at)
            ->orderBy('published_at', 'asc')
            ->first();

        $previousPost = BlogPost::published()
            ->where('published_at', '<', $post->published_at)
            ->orderBy('published_at', 'desc')
            ->first();

        return view('blog.show', compact(
            'post',
            'relatedPosts',
            'nextPost',
            'previousPost'
        ));
    }

    /**
     * Display posts by category
     */
    public function category(string $slug, Request $request): View
    {
        $category = BlogCategory::where('slug', $slug)
            ->active()
            ->firstOrFail();

        $posts = BlogPost::with(['category', 'author'])
            ->published()
            ->where('category_id', $category->id)
            ->recentlyPublished()
            ->paginate(12);

        // Get other categories
        $categories = BlogCategory::active()
            ->withCount('publishedPosts')
            ->where('id', '!=', $category->id)
            ->orderBy('sort_order')
            ->get();

        return view('blog.category', compact('category', 'posts', 'categories'));
    }

    /**
     * Display posts by tag
     */
    // In BlogController.php - replace your tag() method
public function tag(string $tag, Request $request): View
{
    $posts = BlogPost::with(['category', 'author'])
        ->published()
        ->byTag($tag)  // Use the new scope
        ->recentlyPublished()
        ->paginate(12);

    // Rest stays the same but use tags_array accessor
    $relatedTags = BlogPost::published()
        ->byTag($tag)
        ->get()
        ->flatMap(function($post) {
            return $post->tags_array; // Use the new accessor
        })
        ->unique()
        ->reject(fn($t) => $t === $tag)
        ->take(10)
        ->values();

    return view('blog.tag', compact('tag', 'posts', 'relatedTags'));
}



    /**
     * Search blog posts
     */
    public function search(Request $request): View
    {
        $query = $request->get('q', '');
        
        $posts = collect();
        
        if (strlen($query) >= 3) {
            $posts = BlogPost::with(['category', 'author'])
                ->published()
                ->search($query)
                ->recentlyPublished()
                ->paginate(12);
        }

        return view('blog.search', compact('query', 'posts'));
    }

    /**
     * RSS Feed
     */
    public function rss(): Response
{
    $posts = BlogPost::with(['category', 'author'])
        ->published()
        ->recentlyPublished()
        ->limit(20)
        ->get();

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
    $xml .= view('blog.rss', compact('posts'))->render();

    return response($xml, 200, [
        'Content-Type' => 'application/rss+xml; charset=UTF-8'
    ]);
}

    /**
     * Sitemap
     */
    public function sitemap(): Response
    {
        $posts = BlogPost::published()
            ->select(['slug', 'updated_at'])
            ->get();

        $categories = BlogCategory::active()
            ->select(['slug', 'updated_at'])
            ->get();

        $xml = view('blog.sitemap', compact('posts', 'categories'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8'
        ]);
    }

    /**
     * Extract UTM parameters from request
     */
    private function extractUtmParameters(Request $request): ?array
    {
        $utmParams = [];
        
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'] as $param) {
            if ($request->has($param)) {
                $utmParams[$param] = $request->get($param);
            }
        }
        
        return empty($utmParams) ? null : $utmParams;
    }

}