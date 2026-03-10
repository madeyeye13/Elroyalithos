<?php

namespace App\Filament\Resources\ECourseResource\Pages;

use App\Filament\Resources\ECourseResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateECourse extends CreateRecord
{
    protected static string $resource = ECourseResource::class;

    protected function afterCreate(): void
    {
        // Auto-generate SEO fields and currency conversions after creation
        $this->record->generateSeoFields();
        
        try {
            $exchangeRates = ECourseResource::fetchExchangeRates();
            $this->record->updatePriceConversions($exchangeRates);
            
            Notification::make()
                ->title('Course created successfully')
                ->body('SEO fields and currency conversions have been automatically generated.')
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Course created, but currency conversion failed')
                ->body('You can update currency conversions manually from the edit page.')
                ->warning()
                ->send();
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}