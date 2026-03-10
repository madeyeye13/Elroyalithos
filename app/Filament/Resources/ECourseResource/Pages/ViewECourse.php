<?php

namespace App\Filament\Resources\ECourseResource\Pages;

use App\Filament\Resources\ECourseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\Grid;
use App\Models\ECourse;

class ViewECourse extends ViewRecord
{
    protected static string $resource = ECourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Course Overview')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                ImageEntry::make('course_image')
                                    ->label('Course Image'),
                                
                                Grid::make(1)
                                    ->schema([
                                        TextEntry::make('title')
                                            ->size('lg')
                                            ->weight('bold'),
                                        
                                        TextEntry::make('instructor_name')
                                            ->label('Instructor')
                                            ->icon('heroicon-o-user'),
                                        
                                        TextEntry::make('formatted_price')
                                            ->label('Price')
                                            ->icon('heroicon-o-currency-dollar'),
                                        
                                        TextEntry::make('rating')
                                            ->formatStateUsing(fn ($state) => $state ? number_format($state, 1) . '/5 ⭐' : 'No ratings')
                                            ->label('Rating'),
                                    ]),
                            ]),
                        
                        TextEntry::make('description')
                            ->columnSpanFull(),
                    ]),

                Section::make('Course Details')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextEntry::make('total_duration_formatted')
                                    ->label('Duration'),
                                
                                TextEntry::make('modules_count')
                                    ->label('Modules')
                                    ->getStateUsing(fn ($record) => $record->modules()->count()),
                                
                                TextEntry::make('enrollments_count')
                                    ->label('Enrollments')
                                    ->getStateUsing(fn ($record) => $record->completedEnrollments()->count()),
                            ]),
                    ]),

                Section::make('Pricing & Currency')
                    ->schema([
                        TextEntry::make('currency')
                            ->label('Primary Currency'),
                        
                        TextEntry::make('price_conversions')
    ->label('Price in Other Currencies')
    ->formatStateUsing(function ($state) {
        if (!$state) return 'No conversions available';

        // Decode if it's a JSON string
        if (is_string($state)) {
            $state = json_decode($state, true);
        }

        if (!is_array($state)) return 'Invalid conversion data';

        $conversions = [];

        foreach ($state as $currency => $price) {
            $symbol = ECourse::CURRENCY_SYMBOLS[$currency] ?? $currency;
            $decimals = in_array($currency, ['NGN', 'GHS']) ? 0 : 2;
            $conversions[] = "{$currency}: {$symbol} " . number_format($price, $decimals);
        }

        return implode(' | ', $conversions);
    }),
                    ]),

                Section::make('SEO Information')
                    ->schema([
                        TextEntry::make('meta_title')
                            ->label('Meta Title'),
                        
                        TextEntry::make('meta_description')
                            ->label('Meta Description'),
                        
                        TextEntry::make('meta_keywords')
                            ->label('Meta Keywords'),
                    ]),

                Section::make('Status')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                IconEntry::make('is_active')
                                    ->label('Active')
                                    ->boolean(),
                                
                                IconEntry::make('is_featured')
                                    ->label('Featured')
                                    ->boolean(),
                            ]),
                    ]),
            ]);
    }
}