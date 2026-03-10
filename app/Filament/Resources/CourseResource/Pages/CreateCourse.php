<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Str;

class CreateCourse extends CreateRecord
{
    protected static string $resource = CourseResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Generate slug if not provided
        if (empty($data['slug']) && !empty($data['title'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Auto-generate SEO fields
        $data = $this->generateSeoFields($data);
        
        // Generate schema markup
        $data['schema_markup'] = $this->generateSchemaMarkup($data);

        return $data;
    }

    private function generateSeoFields(array $data): array
    {
        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';
        
        // Generate meta title
        if (empty($data['meta_title'])) {
            $data['meta_title'] = Str::limit($title . ' - Professional Culinary Course | Catering Academy', 60);
        }
        
        // Generate meta description
        if (empty($data['meta_description'])) {
            $cleanDescription = strip_tags($description);
            $data['meta_description'] = Str::limit($cleanDescription, 155);
        }
        
        // Generate meta keywords
        if (empty($data['meta_keywords'])) {
            $data['meta_keywords'] = $this->generateKeywords($title, $description);
        }
        
        // Generate OG fields
        if (empty($data['og_title'])) {
            $data['og_title'] = $data['meta_title'];
        }
        
        if (empty($data['og_description'])) {
            $data['og_description'] = $data['meta_description'];
        }

        return $data;
    }

    private function generateKeywords(string $title, string $description): string
    {
        $baseKeywords = [
            'culinary course Nigeria',
            'hospitality training',
            'catering academy',
            'professional cooking',
            'food service training',
            'hospitality certification',
            'culinary arts',
            'restaurant management',
            'food preparation course',
            'hospitality skills'
        ];

        $titleWords = str_word_count(strtolower($title), 1);
        $relevantKeywords = array_filter($baseKeywords, function($keyword) use ($titleWords) {
            foreach ($titleWords as $word) {
                if (strpos($keyword, $word) !== false) {
                    return true;
                }
            }
            return false;
        });

        // Add specific keywords based on title
        $specificKeywords = [];
        foreach ($titleWords as $word) {
            if (in_array($word, ['baking', 'pastry', 'cooking', 'catering', 'hotel', 'restaurant'])) {
                $specificKeywords[] = $word . ' course';
                $specificKeywords[] = $word . ' training Nigeria';
            }
        }

        $allKeywords = array_merge($relevantKeywords, $specificKeywords, array_slice($baseKeywords, 0, 3));
        return implode(', ', array_unique(array_slice($allKeywords, 0, 10)));
    }

    private function generateSchemaMarkup(array $data): array
    {
        $courseFee = $data['course_fee'] ?? 0;
        $discountedPrice = $data['discounted_price'] ?? null;
        $effectivePrice = $discountedPrice && $discountedPrice < $courseFee ? $discountedPrice : $courseFee;

        $offers = [
            '@type' => 'Offer',
            'price' => $effectivePrice,
            'priceCurrency' => 'NGN',
            'availability' => 'https://schema.org/InStock',
        ];

        if ($discountedPrice && $discountedPrice < $courseFee) {
            $offers['priceValidUntil'] = now()->addMonths(3)->format('Y-m-d');
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $data['title'],
            'description' => $data['short_description'] ?? Str::limit(strip_tags($data['description'] ?? ''), 200),
            'provider' => [
                '@type' => 'Organization',
                'name' => 'Catering Academy',
                'sameAs' => [
                    // Add your social media URLs here
                ]
            ],
            'courseMode' => 'blended',
            'timeRequired' => 'P' . ($data['duration_weeks'] ?? 4) . 'W',
            'offers' => $offers,
            'hasCourseInstance' => [
                '@type' => 'CourseInstance',
                'courseMode' => 'blended',
                'instructor' => [
                    '@type' => 'Person',
                    'name' => 'Professional Chef Instructors'
                ]
            ],
            'educationalCredentialAwarded' => ($data['has_certificate'] ?? true) ? 'Certificate of Completion' : null,
            'coursePrerequisites' => 'Basic interest in culinary arts or hospitality',
            'occupationalCategory' => 'Culinary Arts and Food Service',
        ];
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Course created successfully!';
    }
}
