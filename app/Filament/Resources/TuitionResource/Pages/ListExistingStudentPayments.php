<?php
// app/Filament/Resources/TuitionResource/Pages/ListExistingStudentPayments.php

namespace App\Filament\Resources\TuitionResource\Pages;

use App\Filament\Resources\TuitionResource;
use App\Models\CourseRegistration;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Course;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Carbon\Carbon;

class ListExistingStudentPayments extends ListRecords
{
    protected static string $resource = TuitionResource::class;

    protected function getTableQuery(): Builder
    {
        return CourseRegistration::query()
            ->with(['course'])
            ->whereNotNull('paid_amount')
            ->where('paid_amount', '>', 0);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns([
                TextColumn::make('admission_number')
                    ->label('Admission No.')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('full_name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('total_amount')
                    ->label('Total Fee')
                    ->money('NGN')
                    ->sortable(),

                TextColumn::make('paid_amount')
                    ->label('Paid Amount')
                    ->money('NGN')
                    ->sortable()
                    ->color('success'),

                TextColumn::make('balance_amount')
                    ->label('Balance')
                    ->money('NGN')
                    ->sortable()
                    ->color(fn ($state) => $state > 0 ? 'warning' : 'success'),

                BadgeColumn::make('payment_status')
                    ->label('Status')
                    ->colors([
                        'danger' => 'pending',
                        'warning' => 'partial',
                        'success' => 'completed',
                    ])
                    ->icons([
                        'heroicon-o-clock' => 'pending',
                        'heroicon-o-exclamation-triangle' => 'partial',
                        'heroicon-o-check-circle' => 'completed',
                    ]),

                TextColumn::make('payment_completed_at')
                    ->label('Payment Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Registered')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Payment Status')
                    ->options([
                        'pending' => 'Pending',
                        'partial' => 'Partial',
                        'completed' => 'Completed',
                    ]),

                SelectFilter::make('course_id')
                    ->label('Course')
                    ->relationship('course', 'title')
                    ->searchable()
                    ->preload(),

                Filter::make('payment_date_range')
                    ->form([
                        DatePicker::make('payment_from')
                            ->label('Payment From'),
                        DatePicker::make('payment_to')
                            ->label('Payment To'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['payment_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_completed_at', '>=', $date),
                            )
                            ->when(
                                $data['payment_to'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_completed_at', '<=', $date),
                            );
                    }),

                Filter::make('has_balance')
                    ->label('Has Outstanding Balance')
                    ->query(fn (Builder $query): Builder => $query->where('balance_amount', '>', 0)),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->url(fn (CourseRegistration $record): string => route('filament.admin.resources.tuition-payments.view-existing-student', $record)),
            ])
            ->defaultSort('created_at', 'desc');
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('back')
                ->label('Back to All Payments')
                ->icon('heroicon-o-arrow-left')
                ->url(route('filament.admin.resources.tuition-payments.index')),
        ];
    }
}
