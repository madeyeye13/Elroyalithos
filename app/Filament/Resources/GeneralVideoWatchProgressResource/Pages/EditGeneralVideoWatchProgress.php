<?php

namespace App\Filament\Resources\GeneralVideoWatchProgressResource\Pages;

use App\Filament\Resources\GeneralVideoWatchProgressResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGeneralVideoWatchProgress extends EditRecord
{
    protected static string $resource = GeneralVideoWatchProgressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
