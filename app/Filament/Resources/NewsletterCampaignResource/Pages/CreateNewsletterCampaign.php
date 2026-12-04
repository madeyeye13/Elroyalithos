<?php

namespace App\Filament\Resources\NewsletterCampaignResource\Pages;

use App\Filament\Resources\NewsletterCampaignResource;
use App\Services\NewsletterCampaignService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateNewsletterCampaign extends CreateRecord
{
    protected static string $resource = NewsletterCampaignResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        // Creates the campaign and queues every active subscriber
        return app(NewsletterCampaignService::class)->create($data);
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Campaign scheduled. Batches will go out automatically each day.';
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
