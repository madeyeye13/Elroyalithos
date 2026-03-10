<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Str;

class EditCourse extends EditRecord
{
    protected static string $resource = CourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Update slug if title changed
        if (!empty($data['title']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        // Update SEO fields if they're empty
        $data = $this->updateSeoFields($data);
        
        // Update schema markup
        $data['schema_markup'] = $this->generateSchemaMarkup($data);

        return $data;
    }

    private function updateSeoFields(array $data): array
    {
        $title = $data['title'] ?? '';
        $description = $data['description'] ?? '';
        
        // Update meta title if empty
        if (empty($data['meta_title'])) {
            $data['meta_title'] = Str::limit($title . ' - Professional Culinary Course | Catering Academy', 60);
        }
        
        // Update meta description if empty
        if (empty($data['meta_description'])) {
            $cleanDescription = strip_tags($description);
            $data['meta_description'] = Str::limit($cleanDescription, 155);
        }
        
        // Update OG fields if empty
        if (empty($data['og_title'])) {
            $data['og_title'] = $data['meta_title'];
        }
        
        if (empty($data['og_description'])) {
            $data['og_description'] = $data['meta_description'];
        }

        return $data;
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

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Course updated successfully!';
    }
}