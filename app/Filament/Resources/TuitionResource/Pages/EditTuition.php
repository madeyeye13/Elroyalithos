<?php

namespace App\Filament\Resources\TuitionResource\Pages;

use App\Filament\Resources\TuitionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTuition extends EditRecord
{
    protected static string $resource = TuitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
