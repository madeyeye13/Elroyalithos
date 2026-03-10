<?php
// app/Filament/Resources/TuitionResource/Pages/ViewCustomPayment.php

namespace App\Filament\Resources\TuitionResource\Pages;

use App\Filament\Resources\TuitionResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Support\Enums\FontWeight;

class ViewCustomPayment extends ViewRecord
{
    protected static string $resource = TuitionResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Payment Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('payment_reference')
                                    ->label('Payment Reference')
                                    ->weight(FontWeight::Bold)
                                    ->color('primary')
                                    ->copyable(),

                                Infolists\Components\TextEntry::make('payment_status')
                                    ->label('Payment Status')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'completed' => 'success',
                                        'failed' => 'danger',
                                        default => 'gray',
                                    }),
                            ]),

                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('amount')
                                    ->label('Payment Amount')
                                    ->money('NGN')
                                    ->weight(FontWeight::Bold)
                                    ->color('success'),

                                Infolists\Components\TextEntry::make('payment_method')
                                    ->label('Payment Method')
                                    ->badge()
                                    ->color('info'),
                            ]),

                        Infolists\Components\TextEntry::make('payment_date')
                            ->label('Payment Date')
                            ->dateTime('d M Y, h:i A')
                            ->columnSpanFull(),
                    ]),

                Infolists\Components\Section::make('Applicant Information')
                    ->schema([
                        Infolists\Components\Grid::make(2)
                            ->schema([
                                Infolists\Components\TextEntry::make('full_name')
                                    ->label('Full Name')
                                    ->weight(FontWeight::Bold),

                                Infolists\Components\TextEntry::make('email')
                                    ->label('Email Address')
                                    ->color('gray')
                                    ->copyable(),
                            ]),

                        Infolists\Components\TextEntry::make('course_applied_for')
                            ->label('Course Applied For')
                            ->badge()
                            ->color('info')
                            ->columnSpanFull(),
                    ]),

                Infolists\Components\Section::make('Additional Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('notes')
                            ->label('Additional Notes')
                            ->markdown()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
