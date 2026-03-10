<?php

namespace App\Filament\Resources\GeneralVideoWatchProgressResource\Pages;

use App\Filament\Resources\GeneralVideoWatchProgressResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGeneralVideoWatchProgress extends ListRecords
{
    protected static string $resource = GeneralVideoWatchProgressResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
