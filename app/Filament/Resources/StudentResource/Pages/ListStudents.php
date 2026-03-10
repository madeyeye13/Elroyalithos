<?php

namespace App\Filament\Resources\StudentResource\Pages;

use App\Filament\Resources\StudentResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions;
use Filament\Pages\Concerns\ExposesTableToWidgets;

class ListStudents extends ListRecords
{
    use ExposesTableToWidgets;
    
    protected static string $resource = StudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            StudentResource\Widgets\StudentStatsWidget::class,
        ];
    }
}