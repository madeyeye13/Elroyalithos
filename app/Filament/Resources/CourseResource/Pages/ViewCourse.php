<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\CourseResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\Grid;

class ViewCourse extends ViewRecord
{
    protected static string $resource = CourseResource::class;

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
                        Grid::make(3)
                            ->schema([
                                ImageEntry::make('image')
                                    ->label('Course Image')
                                    ->height(200)
                                    ->defaultImageUrl(url('/images/default-course.png')),
                                    
                                TextEntry::make('title')
                                    ->label('Course Title')
                                    ->size('lg')
                                    ->weight('bold'),
                                    
                                TextEntry::make('slug')
                                    ->label('URL Slug')
                                    ->badge()
                                    ->color('gray'),
                            ]),
                            
                        TextEntry::make('short_description')
                            ->label('Short Description'),
                            
                        TextEntry::make('description')
                            ->label('Full Description')
                            ->html(),
                    ]),

                Section::make('Pricing Information')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('formatted_course_fee')
                                    ->label('Course Fee'),
                                    
                                TextEntry::make('formatted_discounted_price')
                                    ->label('Discounted Price')
                                    ->placeholder('No discount'),
                                    
                                TextEntry::make('formatted_registration_fee')
                                    ->label('Registration Fee'),
                                    
                                TextEntry::make('formatted_hostel_fee')
                                    ->label('Hostel Fee')
                                    ->placeholder('Not available'),
                            ]),
                    ]),

                Section::make('Course Options')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                IconEntry::make('has_certificate')
                                    ->label('Certificate')
                                    ->boolean(),
                                    
                                IconEntry::make('has_hostel_option')
                                    ->label('Hostel Option')
                                    ->boolean(),
                                    
                                IconEntry::make('is_active')
                                    ->label('Active')
                                    ->boolean(),
                                    
                                IconEntry::make('is_featured')
                                    ->label('Featured')
                                    ->boolean(),
                            ]),
                    ]),

                Section::make('SEO Information')
                    ->collapsible()
                    ->schema([
                        TextEntry::make('meta_title')
                            ->label('Meta Title'),
                            
                        TextEntry::make('meta_description')
                            ->label('Meta Description'),
                            
                        TextEntry::make('meta_keywords')
                            ->label('Meta Keywords'),
                            
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('og_title')
                                    ->label('Open Graph Title'),
                                    
                                TextEntry::make('og_description')
                                    ->label('Open Graph Description'),
                            ]),
                    ]),
            ]);
    }
}