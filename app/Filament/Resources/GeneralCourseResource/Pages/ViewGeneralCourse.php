<?php

namespace App\Filament\Resources\GeneralCourseResource\Pages;

use App\Filament\Resources\GeneralCourseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewGeneralCourse extends ViewRecord
{
    protected static string $resource = GeneralCourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}