<?php

namespace App\Http\Controllers;

use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Carbon\Carbon;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\Course;
use Illuminate\Http\Request;
use App\Models\ECourse;
use App\Models\GeneralCourse;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class SitemapController extends Controller
{
    /**
     * Clear all Laravel caches
     */
    public function clearCaches(Request $request)
    {
        // Security check
        $providedKey = $request->query('key');
        if ($providedKey !== env('SITEMAP_KEY')) {
            abort(403, 'Unauthorized');
        }
        if ($request->ip() !== env('SITEMAP_ALLOWED_IP')) {
            abort(403, 'IP not allowed');
        }

        try {
            // Clear all caches
            Artisan::call('cache:clear');
            Artisan::call('config:clear');
            Artisan::call('view:clear');
            Artisan::call('route:clear');
            
            // For production, you might want to rebuild these
            if (app()->environment('production')) {
                Artisan::call('config:cache');
                Artisan::call('route:cache');
                Artisan::call('view:cache');
            }

            return response('All caches cleared successfully.', 200);
        } catch (\Exception $e) {
            Log::error('Cache clearing failed: ' . $e->getMessage());
            return response('Cache clearing failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Generate sitemap with dynamic column detection
     */
    public function generateSitemap(Request $request)
    {
        // Security check
        $providedKey = $request->query('key');
        if ($providedKey !== env('SITEMAP_KEY')) {
            abort(403, 'Unauthorized');
        }
        if ($request->ip() !== env('SITEMAP_ALLOWED_IP')) {
            abort(403, 'IP not allowed');
        }

        try {
            // Increase execution time for large sitemaps
            ini_set('max_execution_time', 300);
            ini_set('memory_limit', '512M');

            $sitemap = Sitemap::create();
            $totalUrls = 0;

            // Add static URLs
            $staticUrls = [
                '/',
                '/about',
                '/contact',
                '/academy',
                '/e-learning',
                '/general-courses',
                '/gallery',
                '/blog',
                '/tuition-fee'
                
            ];

            foreach ($staticUrls as $url) {
                $sitemap->add(
                    Url::create($url)
                        ->setLastModificationDate(Carbon::now())
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                        ->setPriority($url === '/' ? 1.0 : 0.8)
                );
                $totalUrls++;
            }

            // Add dynamic blog posts
            try {
                $posts = BlogPost::published()
                    ->select(['slug', 'updated_at'])
                    ->get();
                
                foreach ($posts as $post) {
                    $sitemap->add(
                        Url::create("/blog/{$post->slug}")
                            ->setLastModificationDate($post->updated_at)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                            ->setPriority(0.7)
                    );
                    $totalUrls++;
                }
                Log::info("Added {$posts->count()} blog posts to sitemap");
            } catch (\Exception $e) {
                Log::warning('Could not add blog posts to sitemap: ' . $e->getMessage());
            }

            // Add blog categories
            try {
                if (Schema::hasTable('blog_categories') && Schema::hasColumn('blog_categories', 'slug')) {
                    $categories = BlogCategory::active()
                        ->select(['slug', 'updated_at'])
                        ->get();
                    
                    foreach ($categories as $category) {
                        $sitemap->add(
                            Url::create("/blog/category/{$category->slug}")
                                ->setLastModificationDate($category->updated_at ?? Carbon::now())
                                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY)
                                ->setPriority(0.6)
                        );
                        $totalUrls++;
                    }
                    Log::info("Added {$categories->count()} blog categories to sitemap");
                }
            } catch (\Exception $e) {
                Log::warning('Could not add blog categories to sitemap: ' . $e->getMessage());
            }

            // Add blog tags (only if they exist)
            try {
                $allTags = BlogPost::published()
                    ->whereNotNull('tags')
                    ->pluck('tags')
                    ->flatten()
                    ->unique()
                    ->filter()
                    ->take(50); // Limit to prevent too many URLs

                foreach ($allTags as $tag) {
                    if (!empty($tag)) {
                        $sitemap->add(
                            Url::create("/blog/tag/" . urlencode($tag))
                                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                                ->setPriority(0.5)
                        );
                        $totalUrls++;
                    }
                }
                Log::info("Added {$allTags->count()} blog tags to sitemap");
            } catch (\Exception $e) {
                Log::warning('Could not add blog tags to sitemap: ' . $e->getMessage());
            }

            // Add academy courses
            try {
                if (Schema::hasTable('courses') && Schema::hasColumn('courses', 'slug')) {
                    $courses = Course::active()
                        ->select(['slug', 'updated_at'])
                        ->get();
                    
                    foreach ($courses as $course) {
                        $sitemap->add(
                            Url::create("/academy/{$course->slug}")
                                ->setLastModificationDate($course->updated_at)
                                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                                ->setPriority(0.8)
                        );
                        $totalUrls++;
                    }
                    Log::info("Added {$courses->count()} academy courses to sitemap");
                }
            } catch (\Exception $e) {
                Log::warning('Could not add academy courses to sitemap: ' . $e->getMessage());
            }

            // Add e-learning courses
            try {
                if (Schema::hasTable('e_courses')) {
                    $eCoursesColumns = Schema::getColumnListing('e_courses');
                    $selectColumns = ['id'];
                    
                    if (in_array('slug', $eCoursesColumns)) {
                        $selectColumns[] = 'slug';
                    }
                    if (in_array('updated_at', $eCoursesColumns)) {
                        $selectColumns[] = 'updated_at';
                    }
                    
                    $eCourses = ECourse::select($selectColumns)->get();
                    
                    foreach ($eCourses as $eCourse) {
                        $urlSegment = isset($eCourse->slug) ? $eCourse->slug : $eCourse->id;
                        $sitemap->add(
                            Url::create("/e-courses/{$urlSegment}")
                                ->setLastModificationDate($eCourse->updated_at ?? Carbon::now())
                                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                                ->setPriority(0.8)
                        );
                        $totalUrls++;
                    }
                    Log::info("Added {$eCourses->count()} e-learning courses to sitemap");
                }
            } catch (\Exception $e) {
                Log::warning('Could not add e-learning courses to sitemap: ' . $e->getMessage());
            }

            // Add general courses
            try {
                if (Schema::hasTable('general_courses')) {
                    $generalCoursesColumns = Schema::getColumnListing('general_courses');
                    $selectColumns = ['id'];
                    
                    if (in_array('slug', $generalCoursesColumns)) {
                        $selectColumns[] = 'slug';
                    }
                    if (in_array('title', $generalCoursesColumns)) {
                        $selectColumns[] = 'title';
                    }
                    if (in_array('updated_at', $generalCoursesColumns)) {
                        $selectColumns[] = 'updated_at';
                    }
                    
                    $generalCourses = GeneralCourse::select($selectColumns)->get();
                    
                    foreach ($generalCourses as $gc) {
                        // Check your actual route structure for general courses
                        $urlSegment = isset($gc->slug) ? $gc->slug : $gc->id;
                        
                        // Based on your routes, it looks like it should be:
                        $sitemap->add(
                            Url::create("/general-courses/{$urlSegment}")
                                ->setLastModificationDate($gc->updated_at ?? Carbon::now())
                                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                                ->setPriority(0.7)
                        );
                        $totalUrls++;
                    }
                    Log::info("Added {$generalCourses->count()} general courses to sitemap");
                }
            } catch (\Exception $e) {
                Log::warning('Could not add general courses to sitemap: ' . $e->getMessage());
            }

            // Write sitemap to public directory
            $sitemapPath = public_path('sitemap.xml');
            $sitemap->writeToFile($sitemapPath);

            // Verify the file was created
            if (!file_exists($sitemapPath)) {
                throw new \Exception('Sitemap file was not created successfully');
            }

            $fileSize = filesize($sitemapPath);
            
            Log::info('Sitemap generated successfully', [
                'file_size' => $fileSize,
                'total_urls' => $totalUrls
            ]);

            return response("Sitemap generated successfully. Total URLs: {$totalUrls}, File size: " . number_format($fileSize) . " bytes", 200);

        } catch (\Exception $e) {
            Log::error('Sitemap generation failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response('Sitemap generation failed: ' . $e->getMessage(), 500);
        }
    }

    /**
     * Debug method to check table structures
     */
    public function debugTables(Request $request)
    {
        // Security check
        $providedKey = $request->query('key');
        if ($providedKey !== env('SITEMAP_KEY')) {
            abort(403, 'Unauthorized');
        }

        $tableInfo = [];

        $tables = [
            'blog_posts',
            'blog_categories', 
            'courses',
            'e_courses',
            'general_courses'
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                $tableInfo[$table] = [
                    'exists' => true,
                    'columns' => Schema::getColumnListing($table)
                ];
            } else {
                $tableInfo[$table] = [
                    'exists' => false,
                    'columns' => []
                ];
            }
        }

        return response()->json($tableInfo);
    }

    /**
     * Serve the generated sitemap
     */
    public function sitemap()
    {
        $sitemapPath = public_path('sitemap.xml');
        
        if (!file_exists($sitemapPath)) {
            Log::warning('Sitemap file not found, attempting to generate...');
            abort(404, 'Sitemap not found. Please generate it first.');
        }
        
        return response()->file($sitemapPath, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * Simple fallback sitemap generation using basic XML
     */
    public function generateSitemapFallback(Request $request)
    {
        // Security check
        $providedKey = $request->query('key');
        if ($providedKey !== env('SITEMAP_KEY')) {
            abort(403, 'Unauthorized');
        }
        if ($request->ip() !== env('SITEMAP_ALLOWED_IP')) {
            abort(403, 'IP not allowed');
        }

        try {
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

            // Add static URLs only
            $staticUrls = [
                '/' => ['priority' => '1.0', 'changefreq' => 'weekly'],
                '/about' => ['priority' => '0.8', 'changefreq' => 'monthly'],
                '/contact' => ['priority' => '0.8', 'changefreq' => 'monthly'],
                '/academy' => ['priority' => '0.9', 'changefreq' => 'weekly'],
                '/e-learning' => ['priority' => '0.9', 'changefreq' => 'weekly'],
                '/blog' => ['priority' => '0.9', 'changefreq' => 'daily'],
                '/general-courses' => ['priority' => '0.8', 'changefreq' => 'weekly'],
                '/gallery' => ['priority' => '0.7', 'changefreq' => 'monthly'],
                '/tuition-fee' => ['priority' => '0.7', 'changefreq' => 'monthly'],
            ];

            foreach ($staticUrls as $url => $params) {
                $xml .= '<url>' . PHP_EOL;
                $xml .= '<loc>' . url($url) . '</loc>' . PHP_EOL;
                $xml .= '<lastmod>' . Carbon::now()->toAtomString() . '</lastmod>' . PHP_EOL;
                $xml .= '<changefreq>' . $params['changefreq'] . '</changefreq>' . PHP_EOL;
                $xml .= '<priority>' . $params['priority'] . '</priority>' . PHP_EOL;
                $xml .= '</url>' . PHP_EOL;
            }

            $xml .= '</urlset>' . PHP_EOL;

            // Write to file
            file_put_contents(public_path('sitemap.xml'), $xml);

            return response('Basic sitemap generated successfully using fallback method.', 200);

        } catch (\Exception $e) {
            Log::error('Fallback sitemap generation failed: ' . $e->getMessage());
            return response('Sitemap generation failed: ' . $e->getMessage(), 500);
        }
    }
}