<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Http\Controllers\BlogSeoController;
use App\Models\Course;
use App\Observers\CourseObserver;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Course::observe(CourseObserver::class);
        BlogSeoController::registerViewComposers();
        
        // Add this line to register course SEO composers
        $this->registerCourseSeoComposers();
    }

    /**
     * Register course SEO view composers
     */
    private function registerCourseSeoComposers(): void
    {
        // Course index (academy) page SEO
        View::composer(['courses.academy'], function ($view) {
            if ($view->offsetExists('seoData')) {
                $seoData = $view->offsetGet('seoData');
                $view->with('seo', $this->formatCourseSeoData($seoData));
            }
        });

        // Course details page SEO
        View::composer(['courses.academy-course-details'], function ($view) {
            if ($view->offsetExists('seoData')) {
                $seoData = $view->offsetGet('seoData');
                $course = $view->offsetExists('course') ? $view->offsetGet('course') : null;
                
                $formattedSeo = $this->formatCourseSeoData($seoData);
                
                // Add course-specific breadcrumbs
                $breadcrumbs = $this->generateCourseBreadcrumbs($course);
                
                $view->with([
                    'seo' => $formattedSeo,
                    'breadcrumbs' => $breadcrumbs,
                ]);
            }
        });
    }

    /**
     * Format course SEO data to match the layout expectations
     */
    private function formatCourseSeoData(array $seoData): array
    {
        // Handle schema_markup - it could be a string (JSON) or already an array
        $structuredData = null;
        if (isset($seoData['schema_markup'])) {
            if (is_string($seoData['schema_markup'])) {
                $structuredData = json_decode($seoData['schema_markup'], true);
            } elseif (is_array($seoData['schema_markup'])) {
                $structuredData = $seoData['schema_markup'];
            }
        }

        return [
            'title' => $seoData['title'] ?? config('app.name'),
            'description' => $seoData['description'] ?? '',
            'keywords' => isset($seoData['keywords']) ? explode(', ', $seoData['keywords']) : [],
            'canonical_url' => $seoData['canonical'] ?? url()->current(),
            'og_title' => $seoData['og_title'] ?? $seoData['title'] ?? config('app.name'),
            'og_description' => $seoData['og_description'] ?? $seoData['description'] ?? '',
            'og_image' => $seoData['og_image'] ?? asset('images/default-og-image.jpg'),
            'og_type' => 'website',
            'og_url' => $seoData['og_url'] ?? url()->current(),
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $seoData['og_title'] ?? $seoData['title'] ?? config('app.name'),
            'twitter_description' => $seoData['og_description'] ?? $seoData['description'] ?? '',
            'twitter_image' => $seoData['og_image'] ?? asset('images/default-twitter-image.jpg'),
            'structured_data' => $structuredData,
        ];
    }

    /**
     * Generate breadcrumbs for course pages
     */
    private function generateCourseBreadcrumbs($course = null): array
    {
        $breadcrumbs = [
            ['title' => 'Home', 'url' => url('/')],
            ['title' => 'Academy', 'url' => route('academy')],
        ];

        if ($course) {
            $breadcrumbs[] = [
                'title' => $course->title,
                'url' => route('academy.course.details', $course->slug),
                'current' => true
            ];
        }

        return $breadcrumbs;
    }
}