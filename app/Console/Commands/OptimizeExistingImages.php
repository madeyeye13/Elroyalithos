<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Course;
use App\Services\ImageOptimizationService;

class OptimizeExistingImages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'images:optimize {--force : Force re-optimization of already optimized images}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize existing course images';

    /**
     * Execute the console command.
     */
    public function handle(ImageOptimizationService $optimizationService)
    {
        $courses = Course::whereNotNull('image')->get();
        $force = $this->option('force');

        if ($courses->isEmpty()) {
            $this->info('No courses with images found.');
            return;
        }

        $this->info("Found {$courses->count()} courses with images.");
        $progressBar = $this->output->createProgressBar($courses->count());

        foreach ($courses as $course) {
            // Skip if already optimized and not forcing
            if (!$force && $course->optimized_images) {
                $progressBar->advance();
                continue;
            }

            try {
            if ($force) {
                $optimizationService->cleanupOptimizedImages($course->image);
            }

            $optimizedImages = $optimizationService->optimizeImage($course->image, 'courses');
            $course->update(['optimized_images' => $optimizedImages]);
            $this->newLine();
            $this->info("✓ Optimized images for: {$course->title}");
        } catch (\Exception $e) {
            $this->newLine();
            $this->error("✗ Failed to optimize images for {$course->title}: {$e->getMessage()}");
        }


            $progressBar->advance();
        }

        $progressBar->finish();
        $this->newLine();
        $this->info('Image optimization completed!');
    }
}