<?php

namespace App\Filament\Resources\ECourseResource\Pages;

use App\Filament\Resources\ECourseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;
use App\Models\ECourse;

class ListECourses extends ListRecords
{
    protected static string $resource = ECourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Courses'),
            'active' => Tab::make('Active')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', true))
                ->badge(function () {
                    return ECourse::where('is_active', true)->count();
                }),
            'featured' => Tab::make('Featured')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_featured', true))
                ->badge(function () {
                    return ECourse::where('is_featured', true)->count();
                }),
            'inactive' => Tab::make('Inactive')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('is_active', false))
                ->badge(function () {
                    return ECourse::where('is_active', false)->count();
                }),
        ];
    }
}

