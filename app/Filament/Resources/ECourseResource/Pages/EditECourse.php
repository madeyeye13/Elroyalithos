<?php

namespace App\Filament\Resources\ECourseResource\Pages;

use App\Filament\Resources\ECourseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Filament\Notifications\Notification;

class EditECourse extends EditRecord
{
    protected static string $resource = ECourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
            
            Actions\Action::make('regenerate_seo')
                ->label('Regenerate SEO')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->action(function () {
                    $this->record->generateSeoFields();
                    $this->record->save();
                    
                    Notification::make()
                        ->title('SEO fields regenerated successfully')
                        ->success()
                        ->send();
                        
                    $this->redirect($this->getResource()::getUrl('edit', ['record' => $this->record]));
                }),

            Actions\Action::make('update_currencies')
                ->label('Update Currencies')
                ->icon('heroicon-o-currency-dollar')
                ->color('success')
                ->action(function () {
                    try {
                        $exchangeRates = ECourseResource::fetchExchangeRates();
                        $this->record->updatePriceConversions($exchangeRates);
                        
                        Notification::make()
                            ->title('Currency conversions updated successfully')
                            ->success()
                            ->send();
                            
                        $this->redirect($this->getResource()::getUrl('edit', ['record' => $this->record]));
                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Failed to update currency conversions')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }

    protected function afterSave(): void
    {
        // Regenerate SEO if title changed and auto-generation is enabled
        if ($this->record->wasChanged('title')) {
            $this->record->generateSeoFields();
            $this->record->save();
        }
    }
}
