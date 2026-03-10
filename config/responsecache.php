<?php

return [
    /*
     * Determine if the response cache middleware should be enabled.
     */
    'enabled' => env('RESPONSE_CACHE_ENABLED', true),

    /*
     *  The given class will determinate if a request should be cached. The
     *  default class will cache all successful GET-requests.
     *
     *  You can provide your own class given that it implements the
     *  CacheProfile interface.
     */
    'cache_profile' => Spatie\ResponseCache\CacheProfiles\CacheAllSuccessfulGetRequests::class,

    /*
     *  Optionally, you can specify a header that will force a cache bypass.
     *  This can be useful to monitor the performance of your application.
     */
    'cache_bypass_header' => [
        'name' => env('CACHE_BYPASS_HEADER_NAME', null),
        'value' => env('CACHE_BYPASS_HEADER_VALUE', null),
    ],

    /*
     * When using the default CacheRequestFilter this setting controls the
     * default number of seconds responses must be cached.
     */
    'cache_lifetime_in_seconds' => (int) env('RESPONSE_CACHE_LIFETIME', 60 * 60 * 24 * 7),

    /*
     * This setting determines if a http header named with the cache time
     * should be added to a cached response. This can be handy when
     * debugging.
     */
    'add_cache_time_header' => env('APP_DEBUG', false),

    /*
     * This setting determines the name of the http header that contains
     * the time at which the response was cached
     */
    'cache_time_header_name' => env('RESPONSE_CACHE_HEADER_NAME', 'laravel-responsecache'),

    /*
     * This setting determines if a http header named with the cache age
     * should be added to a cached response. This can be handy when
     * debugging.
     * ONLY works when "add_cache_time_header" is also active!
     */
    'add_cache_age_header' => env('RESPONSE_CACHE_AGE_HEADER', false),

    /*
     * This setting determines the name of the http header that contains
     * the age of cache
     */
    'cache_age_header_name' => env('RESPONSE_CACHE_AGE_HEADER_NAME', 'laravel-responsecache-age'),

    /*
     * Here you may define the cache store that should be used to store
     * requests. This can be the name of any store that is
     * configured in app/config/cache.php
     */
    'cache_store' => env('RESPONSE_CACHE_DRIVER', 'file'),

    /*
     * Here you define which http methods may be cached.
     */
    'allowed_http_methods' => [
        'GET',
        'HEAD',
    ],

    /*
     * Here you may define if the cache should differentiate between
     * different query parameters.
     */
    'cache_different_query_params' => true,

    /*
     * Here you may define a list of strings that,
     * when present in the request URL, will not be cached.
     */
    'never_cache_urls' => [
        // Authentication & User Management
        '/login',
        '/register',
        '/logout',
        '/password/*',
        '/forgot-password',
        '/reset-password/*',
        '/profile',
        
        // Admin & Dashboard Areas
        '/admin/*',
        '/dashboard/*',
        '/e-learning-dashboard',
        
        // Payment & Transactions
        '/academy/*/checkout',
        '/academy/*/register',
        '/course-registration/payment/*',
        '/e-courses/*/purchase',
        '/e-courses/payment/callback',
        '/tuition/check-student',
        '/tuition/process-*',
        '/tuition/payment/callback',
        
        // Dynamic/Interactive Content
        '/chat/*',
        '/newsletter/subscribe',
        '/newsletter/unsubscribe/*',
        '/blog/comments',
        '/blog/comments/*/like',
        
        // Course Learning & Progress
        '/e-courses/*/learn',
        '/e-courses/*/review',
        '/course/video/*',
        '/debug/video/*',
        '/general-course/*/viewer',
        '/general-course/verify-access',
        '/general-course/saved-code',
        '/general-course/clear-saved-code',
        '/general-course/*/video/*/stream',
        '/general-course/*/video/*/player',
        '/general-course/*/video/*/progress',
        '/general-course/*/resource/*/download',
        
        // API & AJAX Endpoints
        '/api/*',
        '/academy/*/calculate-pricing',
        
        // System/Maintenance URLs
        '/clear-caches-*',
        '/generate-sitemap-*',
        '/debug-tables-*',
        '/optimize-clear',
        
        // Search & Dynamic Content
        '/blog/search',
        '/registration/*',
        '/home',
    ],


    /*
     * Here you may define a list of strings that,
     * when present in the request URL, will always be cached.
     */
    'always_cache_urls' => [
        // Static Content Pages
        '/',
        '/about',
        '/contact',
        '/gallery',
        
        // Blog Content (read-only)
        '/blog',
        '/blog/category/*',
        '/blog/tag/*',
        '/blog/*/(?!comments)',  // Blog posts but not comment endpoints
        '/blog/feed/rss',
        '/blog/sitemap.xml',
        
        // Course Listings (read-only)
        '/academy',
        '/courses',
        '/e-learning',
        '/general-courses',
        '/tuition-fee',
        
        // Course Details (read-only)
        '/academy/*/(?!checkout|register)',  // Course details but not checkout/register
        '/courses/*',
        '/e-courses/*/(?!purchase|learn|review)',  // Course details but not interactive parts
        
        // SEO & Public Resources
        '/sitemap.xml',
    ],


    /*
     * Here you may define which user agents should not be cached.
     */
    'never_cache_user_agents' => [
    'Googlebot',
    'Bingbot',
    'AhrefsBot',
    'SemrushBot',
    'Moz',
    'MJ12bot',
    'Screaming Frog',
    ],



    /*
     * Here you may define replacers that dynamically replace content from the response.
     * Each replacer must implement the Replacer interface.
     */
    'replacers' => [
        \Spatie\ResponseCache\Replacers\CsrfTokenReplacer::class,
    ],
    

    /*
     * If the cache driver you configured supports tags, you may specify a tag name
     * here. All responses will be tagged. When clearing the responsecache only
     * items with that tag will be flushed.
     *
     * You may use a string or an array here.
     */
    'cache_tag' => '',

    /*
     * This class is responsible for generating a hash for a request. This hash
     * is used to look up a cached response.
     */
    'hasher' => \Spatie\ResponseCache\Hasher\DefaultHasher::class,

    /*
     * This class is responsible for serializing responses.
     */
    'serializer' => \Spatie\ResponseCache\Serializers\DefaultSerializer::class,
];
