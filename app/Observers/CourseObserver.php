<?php

namespace App\Observers;

use App\Models\Course;
use App\Services\SeoHelperService;
use Illuminate\Support\Str;

class CourseObserver
{
    /**
     * Handle the Course "creating" event.
     */
    public function creating(Course $course): void
    {
        // Auto-generate slug
        if (empty($course->slug) && !empty($course->title)) {
            $course->slug = $this->generateUniqueSlug($course->title);
        }

        // Auto-generate SEO fields only if they're empty
        $this->generateSeoFields($course);
        
        // Generate schema markup
        $course->schema_markup = $this->generateSchemaMarkup($course);
    }

    /**
     * Handle the Course "updating" event.
     */
    public function updating(Course $course): void
    {
        // Update slug if title changed and slug is empty
        if ($course->isDirty('title') && empty($course->slug)) {
            $course->slug = $this->generateUniqueSlug($course->title);
        }

        // Update SEO fields if title changed and fields are empty
        if ($course->isDirty('title')) {
            $this->updateSeoFields($course);
        }
        
        // Always update schema markup
        $course->schema_markup = $this->generateSchemaMarkup($course);
    }

    /**
     * Generate unique slug for the course
     */
    private function generateUniqueSlug(string $title, int $suffix = 0): string
    {
        $baseSlug = Str::slug($title);
        $slug = $suffix > 0 ? $baseSlug . '-' . $suffix : $baseSlug;
        
        // Check if slug exists
        $exists = Course::where('slug', $slug)->exists();
        
        if ($exists) {
            return $this->generateUniqueSlug($title, $suffix + 1);
        }
        
        return $slug;
    }

    /**
     * Generate SEO fields for new courses
     */
    private function generateSeoFields(Course $course): void
    {
        // Generate meta title (max 55 characters for safety)
        if (empty($course->meta_title)) {
            $course->meta_title = SeoHelperService::generateMetaTitle($course->title, 55);
        }

        // Generate meta description (max 145 characters for safety)
        if (empty($course->meta_description)) {
            $course->meta_description = SeoHelperService::generateMetaDescription(
                $course->title, 
                $course->description ?? '',
                145
            );
        }

        // Generate meta keywords
        if (empty($course->meta_keywords)) {
            $course->meta_keywords = SeoHelperService::generateKeywords($course->title);
        }

        // Generate short description if empty
        if (empty($course->short_description)) {
            $course->short_description = SeoHelperService::generateShortDescription($course->title);
        }

        // Generate full description if empty
        if (empty($course->description)) {
            $course->description = SeoHelperService::generateFullDescription($course->title);
        }

        // Generate Open Graph fields
        if (empty($course->og_title)) {
            $course->og_title = SeoHelperService::generateOGTitle($course->title);
        }

        if (empty($course->og_description)) {
            $course->og_description = $course->meta_description;
        }

        // Generate canonical URL
        if (empty($course->canonical_url)) {
            $course->canonical_url = route('courses.show', $course->slug ?? Str::slug($course->title));
        }
    }

    /**
     * Update SEO fields for existing courses
     */
    private function updateSeoFields(Course $course): void
    {
        // Only update if fields are empty (preserve manual edits)
        if (empty($course->meta_title)) {
            $course->meta_title = SeoHelperService::generateMetaTitle($course->title, 55);
        }

        if (empty($course->meta_description)) {
            $course->meta_description = SeoHelperService::generateMetaDescription(
                $course->title, 
                $course->description ?? '',
                145
            );
        }

        if (empty($course->meta_keywords)) {
            $course->meta_keywords = SeoHelperService::generateKeywords($course->title);
        }

        if (empty($course->short_description)) {
            $course->short_description = SeoHelperService::generateShortDescription($course->title);
        }

        // Update Open Graph fields if they match the old meta fields
        if ($course->og_title === $course->getOriginal('meta_title')) {
            $course->og_title = SeoHelperService::generateOGTitle($course->title);
        }

        if ($course->og_description === $course->getOriginal('meta_description')) {
            $course->og_description = $course->meta_description;
        }
    }

    /**
     * Generate schema markup
     */
    private function generateSchemaMarkup(Course $course): array
    {
        return SeoHelperService::generateCourseSchema([
            'title' => $course->title,
            'short_description' => $course->short_description,
            'description' => $course->description,
            'course_fee' => $course->course_fee,
            'discounted_price' => $course->discounted_price,
            'registration_fee' => $course->registration_fee,
            'hostel_fee' => $course->hostel_fee,
            'duration_weeks' => $course->duration_weeks,
            'has_certificate' => $course->has_certificate,
            'slug' => $course->slug ?? Str::slug($course->title),
            'image' => $course->image,
        ]);
    }
}