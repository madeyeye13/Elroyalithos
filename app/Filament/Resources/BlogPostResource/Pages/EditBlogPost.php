<?php

namespace App\Filament\Resources\BlogPostResource\Pages;

use App\Filament\Resources\BlogPostResource;
use Filament\Actions;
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