<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Services\ImageOptimizationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Small follow-up update (2 Dec 2026, evening). Only touches:
 *  - African Cuisine -> Nigerian Cuisine (title, address, SEO)
 *  - New pictures for Nigerian Cuisine, Sugarcraft and Bread Making
 *  - Course order on the Academy page
 * Nothing else is changed, so edits made in the admin are kept.
 *
 *   php artisan db:seed --class=CourseUpdatesDec2026BSeeder --force
 */
class CourseUpdatesDec2026BSeeder extends Seeder
{
    public function run(): void
    {
        // 1) African Cuisine -> Nigerian Cuisine
        $nigerian = Course::whereIn('slug', ['culinary-arts-african-cuisine', 'culinary-arts-nigerian-cuisine'])->first();
        if ($nigerian) {
            $nigerian->forceFill([
                'title' => 'Culinary Arts – Nigerian Cuisine',
                'slug' => 'culinary-arts-nigerian-cuisine',
                'package_name' => 'Culinary Arts – Nigerian Cuisine',
                'meta_title' => 'Nigerian Cuisine Course (4 Weeks) – Lagos',
                'meta_description' => '4-week Nigerian cuisine course in Lagos: soups and stews, rice dishes, snacks, street food and seasoning. Practical ingredients provided.',
                'og_title' => 'Nigerian Cuisine Course (4 Weeks) – Lagos',
                'og_description' => '4-week Nigerian cuisine course in Lagos: soups and stews, rice dishes, snacks, street food and seasoning. Practical ingredients provided.',
                'canonical_url' => url('/academy/culinary-arts-nigerian-cuisine'),
            ])->saveQuietly();
            $this->command?->info('Renamed to: Culinary Arts – Nigerian Cuisine');
        }

        // 2) New pictures
        $this->setPhoto('culinary-arts-nigerian-cuisine', 'nigerian-cuisine.jpg');
        $this->setPhoto('sugarcraft-and-specialty-cake-design', 'sugarcraft-specialty-cake.jpg');
        $this->setPhoto('bread-making-and-nigerian-pastry', 'bread-making-nigerian-pastry.jpg');

        // 3) Order on the Academy page (and homepage featured courses)
        $order = [
            'professional-chef-course' => 1,              // Professional Culinary Arts
            'cake-making-and-sugarcraft' => 2,            // Professional Cake Making & Sugarcraft
            'professional-combination-chef-course' => 3,  // Professional Combination Chef Course
            'culinary-arts-continental-cuisine' => 4,
            'culinary-arts-nigerian-cuisine' => 5,
            'bread-making-and-nigerian-pastry' => 6,
            'cake-making-and-decorating' => 7,
            'sugarcraft-and-specialty-cake-design' => 8,
        ];
        foreach ($order as $slug => $position) {
            Course::where('slug', $slug)->update(['sort_order' => $position]);
        }
        $this->command?->info('Course order updated.');
    }

    private function setPhoto(string $slug, string $file): void
    {
        $course = Course::where('slug', $slug)->first();
        $source = public_path('images/course-photos/' . $file);

        if (!$course || !file_exists($source)) {
            $this->command?->warn("Skipped photo for {$slug}");
            return;
        }

        $contents = file_get_contents($source);
        $target = "courses/2026/{$slug}-" . substr(md5($contents), 0, 8) . '.jpg';
        if (!Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, $contents);
        }

        $course->image = $target;
        $course->optimized_images = (new ImageOptimizationService())->optimizeImage($target, 'courses');
        $course->saveQuietly();

        $this->command?->info("New photo: {$course->title}");
    }
}
