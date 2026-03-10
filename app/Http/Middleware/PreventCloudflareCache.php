<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PreventCloudflareCache
{
    protected $excludedPaths = [
        // Copy from your responsecache.php config
        '/login',
        '/register',
        '/logout',
        '/password/',
        '/forgot-password',
        '/reset-password/',
        '/profile',
        '/admin/',
        '/dashboard/',
        '/e-learning-dashboard',
        '/academy/',
        '/course-registration/',
        '/e-courses/',
        '/tuition/',
        '/chat/',
        '/newsletter/',
        '/blog/comments',
        '/blog/search',
        '/api/',
        '/clear-caches-',
        '/generate-sitemap-',
        '/optimize-clear',
        '/registration/',
        '/home',
    ];

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        foreach ($this->excludedPaths as $path) {
            if (str($request->path())->startsWith(ltrim($path, '/'))) {
                return $response
                    ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                    ->header('Pragma', 'no-cache');
            }
        }

        return $response;
    }
}
