<?php
// app/Filament/Resources/TuitionResource/Pages/ViewExistingStudentPayment.php

namespace App\Filament\Resources\TuitionResource\Pages;

use App\Filament\Resources\TuitionResource;
use App\Models\CourseRegistration;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Support\Enums\FontWeight;
use App\Models\Course;

class ViewExistingStudentPayment extends ViewRecord
{
    protected static string $resource = TuitionResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Student Information')
                    ->schema([
                        Infolists\Components\Split::make([
                            Infolists\Components\Grid::make(2)
                                ->schema([
                                    Infolists\Components\TextEntry::make('admission_number')
                                        ->label('Admission Number')
                                        ->weight(FontWeight::Bold)
                                        ->color('primary'),
                                    
                                    Infolists\Components\TextEntry::make('full_name')
                                        ->label('Full Name')
                                        ->weight(FontWeight::Bold),
                                    
                                    Infolists\Components\TextEntry::make('email')
                                        ->label('Email Address')
                                        ->color('gray'),
                                    
                                    Infolists\Components\TextEntry::make('phone_number')
                                        ->label('Phone Number'),
                                ]),
                        ]),
                        
                        Infolists\Components\TextEntry::make('title')
                            ->label('Course Enrolled')
                            ->badge()
                            ->color('info'),
                    ])
                    ->columns(2),

                Infolists\Components\Section::make('Payment Details')
                    ->schema([
                        Infolists\Components\Grid::make(3)
                            ->schema([
                                Infolists\Components\TextEntry::make('total_amount')
                                    ->label('Total Course Fee')
                                    ->money('NGN')
                                    ->weight(FontWeight::Bold)
                                    ->color('gray'),
                                
                                Infolists\Components\TextEntry::make('paid_amount')
                                    ->label('Amount Paid')
                                    ->money('NGN')
                                    ->weight(FontWeight::Bold)
                                    ->color('success'),
                                
                                Infolists\Components\TextEntry::make('balance_amount')
                                    ->label('Outstanding Balance')
                                    ->money('NGN')
                                    ->weight(FontWeight::Bold)
                                    ->color(fn ($state) => $state > 0 ? 'warning' : 'success'),
                            ]),
                        
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('payment_status')
                                    ->label('Payment Status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'danger',
                                        'partial' => 'warning',
                                        'completed' => 'success',
                                        default => 'gray',
                                    }),
                                
                                Infolists\Components\TextEntry::make('payment_type')
                                    ->label('Payment Type')
                                    ->badge()
                                    ->color('info'),
                            ]),
                    ]),

                Infolists\Components\Section::make('Academic Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('training_start_date')
                                    ->label('Training Start Date')
                                    ->date(),
                                
                                Infolists\Components\TextEntry::make('admission_status')
                                    ->label('Admission Status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'admitted' => 'success',
                                        'rejected' => 'danger',
                                        default => 'gray',
                                    }),
                                
                                Infolists\Components\TextEntry::make('include_hostel')
                                    ->label('Hostel Accommodation')
                                    ->formatStateUsing(fn (bool $state): string => $state ? 'Yes' : 'No')
                                    ->badge()
                                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                                
                                Infolists\Components\TextEntry::make('hostel_fee')
                                    ->label('Hostel Fee')
                                    ->money('NGN')
                                    ->placeholder('Not applicable'),
                            ]),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Payment History')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('paystack_reference')
                                    ->label('Payment Reference')
                                    ->placeholder('No reference available'),
                                
                                Infolists\Components\TextEntry::make('payment_completed_at')
                                    ->label('Payment Completed')
                                    ->dateTime()
                                    ->placeholder('Not completed'),
                            ]),
                        
                        Infolists\Components\TextEntry::make('notes')
                            ->label('Notes')
                            ->placeholder('No notes available')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                Infolists\Components\Section::make('Registration Details')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('created_at')
                                    ->label('Registration Date')
                                    ->dateTime(),
                                
                                Infolists\Components\TextEntry::make('updated_at')
                                    ->label('Last Updated')
                                    ->dateTime(),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Back to Existing Students')
                ->icon('heroicon-o-arrow-left')
                ->url(route('filament.admin.resources.tuition-payments.existing-students')),
        ];
    }
}