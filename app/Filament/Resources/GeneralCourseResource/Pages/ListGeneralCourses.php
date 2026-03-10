<?php

namespace App\Filament\Resources\GeneralCourseResource\Pages;

use App\Filament\Resources\GeneralCourseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListGeneralCourses extends ListRecords
{
    protected static string $resource = GeneralCourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
