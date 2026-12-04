<?php

namespace App\Filament\Resources\BlogPostResource\Pages;

use App\Filament\Resources\BlogPostResource;
use App\Filament\Resources\NewsletterCampaignResource;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterSubscriber;
use App\Services\NewsletterCampaignService;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditBlogPost extends EditRecord
{
    protected static string $resource = BlogPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('preview')
                ->label('Preview')
                ->icon('heroicon-o-eye')
                ->url(fn ($record) => "/blog/{$record->slug}")
                ->openUrlInNewTab()
                ->visible(fn ($record) => $record->status === 'published'),

            Actions\Action::make('email_subscribers')
                ->label('Email subscribers')
                ->icon('heroicon-o-megaphone')
                ->color('success')
                ->visible(fn ($record) => $record->status === 'published')
                ->modalHeading('Tell your newsletter subscribers about this post')
                ->modalDescription(fn () => NewsletterSubscriber::active()->count() . ' active subscribers. The email is sent in daily batches; you can pause it any time under Marketing → Newsletter Campaigns.')
                ->form([
                    Forms\Components\TextInput::make('subject')
                        ->default(fn ($record) => 'New on our blog: ' . $record->title)
                        ->required()
                        ->maxLength(255),
                    Forms\Components\Grid::make(3)->schema([
                        Forms\Components\TextInput::make('daily_limit')
                            ->label('Emails per day')
                            ->numeric()->minValue(1)->maxValue(2000)
                            ->default(100)->required(),
                        Forms\Components\DatePicker::make('starts_on')
                            ->label('Start date')
                            ->default(now(NewsletterCampaignService::TIMEZONE)->toDateString())
                            ->required(),
                        Forms\Components\Select::make('send_hour')
                            ->label('Send from (Lagos time)')
                            ->options(NewsletterCampaignResource::hourOptions())
                            ->default(9)->required(),
                    ]),
                ])
                ->action(function ($record, array $data) {
                    if (NewsletterCampaign::where('blog_post_id', $record->id)->whereIn('status', ['scheduled', 'paused'])->exists()) {
                        Notification::make()->title('A campaign for this post is already running')
                            ->body('See Marketing → Newsletter Campaigns.')->warning()->send();
                        return;
                    }

                    $campaign = app(NewsletterCampaignService::class)->createForBlogPost($record, $data);

                    Notification::make()
                        ->title("Scheduled for {$campaign->total_recipients} subscribers")
                        ->body("{$campaign->daily_limit} per day from " . $campaign->starts_on->format('d M Y') . '.')
                        ->success()
                        ->send();
                }),

            Actions\Action::make('duplicate')
                ->label('Duplicate')
                ->icon('heroicon-o-document-duplicate')
                ->action(function ($record) {
                    $newRecord = $record->replicate();
                    $newRecord->title = $record->title . ' (Copy)';
                    $newRecord->slug = $record->slug . '-copy';
                    $newRecord->status = 'draft';
                    $newRecord->published_at = null;
                    $newRecord->views_count = 0;
                    $newRecord->likes_count = 0;
                    $newRecord->shares_count = 0;
                    $newRecord->comments_count = 0;
                    $newRecord->save();

                    $this->redirect(static::getResource()::getUrl('edit', ['record' => $newRecord]));
                }),

            Actions\DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        // Set published_at if status changed to published
        if ($data['status'] === 'published' && !$record->published_at) {
            $data['published_at'] = now();
        }

        // Clear published_at if status changed from published
        if ($data['status'] !== 'published' && $record->published_at) {
            $data['published_at'] = null;
        }

        $record->update($data);
        return $record;
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Blog post updated successfully!';
    }
}