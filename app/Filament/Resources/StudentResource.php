<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Models\CourseRegistration;
use App\Models\Course;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;

class StudentResource extends Resource
{
    protected static ?string $model = CourseRegistration::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    
    protected static ?string $navigationLabel = 'Students';
    
    protected static ?string $modelLabel = 'Student';
    
    protected static ?string $pluralModelLabel = 'Students';

    protected static ?string $navigationGroup = 'Academy';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Personal Information')
                    ->schema([
                        Forms\Components\TextInput::make('admission_number')
                            ->disabled()
                            ->visible(fn ($record) => $record && $record->admission_number),
                        Forms\Components\TextInput::make('full_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone_number')
                            ->tel()
                            ->required()
                            ->maxLength(20),
                        Forms\Components\DatePicker::make('date_of_birth')
                            ->required(),
                        Forms\Components\TextInput::make('qualification')
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Location Information')
                    ->schema([
                        Forms\Components\TextInput::make('city')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('state')
                            ->maxLength(100),
                        Forms\Components\TextInput::make('country')
                            ->maxLength(100),
                    ])->columns(3),

                Forms\Components\Section::make('Course Information')
                    ->schema([
                        Forms\Components\Select::make('course_id')
                            ->relationship('course', 'title')
                            ->required(),
                        Forms\Components\DatePicker::make('training_start_date')
                            ->required(),
                        Forms\Components\Textarea::make('culinary_skills')
                            ->rows(3)
                            ->maxLength(1000),
                        Forms\Components\TextInput::make('referral_source')
                            ->maxLength(255),
                        Forms\Components\Toggle::make('include_hostel')
                            ->label('Include Hostel Accommodation'),
                    ])->columns(2),

                Forms\Components\Section::make('Status')
                    ->schema([
                        Forms\Components\Select::make('admission_status')
                            ->options([
                                'pending' => 'Pending',
                                'admitted' => 'Admitted',
                                'rejected' => 'Rejected',
                                'deferred' => 'Deferred',
                            ])
                            ->required(),
                        Forms\Components\DateTimePicker::make('admitted_at')
                            ->visible(fn ($get) => $get('admission_status') === 'admitted'),
                    ])->columns(2),

                Forms\Components\Section::make('Additional Notes')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->rows(4),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('admission_number')
                    ->label('Admission #')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('phone_number')
                    ->label('Phone')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('training_start_date')
                    ->label('Start Date')
                    ->date('M d, Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('admission_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'admitted' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        'deferred' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        'refunded' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\TextColumn::make('state')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('country')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('include_hostel')
                    ->label('Hostel')
                    ->boolean()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('admitted_at')
                    ->label('Admitted Date')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registered')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('admission_status')
                    ->options([
                        'pending' => 'Pending',
                        'admitted' => 'Admitted',
                        'rejected' => 'Rejected',
                        'deferred' => 'Deferred',
                    ]),
                SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
                SelectFilter::make('course_id')
                    ->relationship('course', 'title')
                    ->label('Course'),
                SelectFilter::make('state')
                    ->options(function () {
                        return CourseRegistration::whereNotNull('state')
                            ->distinct()
                            ->pluck('state', 'state')
                            ->toArray();
                    }),
                SelectFilter::make('country')
                    ->options(function () {
                        return CourseRegistration::whereNotNull('country')
                            ->distinct()
                            ->pluck('country', 'country')
                            ->toArray();
                    }),
                Filter::make('include_hostel')
                    ->query(fn (Builder $query): Builder => $query->where('include_hostel', true))
                    ->label('Hostel Students Only'),
                Filter::make('registration_date_range')
                    ->form([
                        DatePicker::make('registered_from')
                            ->label('Registered From'),
                        DatePicker::make('registered_until')
                            ->label('Registered Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['registered_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['registered_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
                Filter::make('training_date_range')
                    ->form([
                        DatePicker::make('training_from')
                            ->label('Training Start From'),
                        DatePicker::make('training_until')
                            ->label('Training Start Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['training_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('training_start_date', '>=', $date),
                            )
                            ->when(
                                $data['training_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('training_start_date', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Student Profile')
                    ->schema([
                        Infolists\Components\TextEntry::make('admission_number')
                            ->label('Admission Number')
                            ->visible(fn ($record) => $record->admission_number),
                        Infolists\Components\TextEntry::make('full_name')
                            ->label('Full Name'),
                        Infolists\Components\TextEntry::make('email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('phone_number')
                            ->label('Phone Number'),
                        Infolists\Components\TextEntry::make('date_of_birth')
                            ->label('Date of Birth')
                            ->date('M d, Y'),
                        Infolists\Components\TextEntry::make('qualification')
                            ->label('Qualification'),
                    ])->columns(2),

                Infolists\Components\Section::make('Location')
                    ->schema([
                        Infolists\Components\TextEntry::make('city')
                            ->label('City'),
                        Infolists\Components\TextEntry::make('state')
                            ->label('State'),
                        Infolists\Components\TextEntry::make('country')
                            ->label('Country'),
                    ])->columns(3),

                Infolists\Components\Section::make('Course Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('course.title')
                            ->label('Course'),
                        Infolists\Components\TextEntry::make('training_start_date')
                            ->label('Training Start Date')
                            ->date('M d, Y'),
                        Infolists\Components\TextEntry::make('referral_source')
                            ->label('How did you hear about us?'),
                        Infolists\Components\IconEntry::make('include_hostel')
                            ->label('Hostel Accommodation')
                            ->boolean(),
                        Infolists\Components\TextEntry::make('culinary_skills')
                            ->label('Culinary Skills & Experience')
                            ->columnSpanFull(),
                    ])->columns(2),

                Infolists\Components\Section::make('Status & Dates')
                    ->schema([
                        Infolists\Components\TextEntry::make('admission_status')
                            ->label('Admission Status')
                            ->formatStateUsing(fn (string $state): string => ucfirst($state))
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'admitted' => 'success',
                                'pending' => 'warning',
                                'rejected' => 'danger',
                                'deferred' => 'gray',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('payment_status')
                            ->label('Payment Status')
                            ->formatStateUsing(fn (string $state): string => ucfirst($state))
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'paid' => 'success',
                                'pending' => 'warning',
                                'failed' => 'danger',
                                'refunded' => 'gray',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('admitted_at')
                            ->label('Admitted Date')
                            ->dateTime('M d, Y H:i A')
                            ->visible(fn ($record) => $record->admitted_at),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Registration Date')
                            ->dateTime('M d, Y H:i A'),
                    ])->columns(2),

                Infolists\Components\Section::make('Payment Summary')
                    ->schema([
                        Infolists\Components\TextEntry::make('payment_type')
                            ->label('Payment Type')
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'full' => 'Full Payment',
                                'upfront' => '70% Upfront Payment',
                                default => $state,
                            }),
                        Infolists\Components\TextEntry::make('total_amount')
                            ->label('Total Amount')
                            ->money('NGN'),
                        Infolists\Components\TextEntry::make('amount_to_pay')
                            ->label('Amount to Pay')
                            ->money('NGN'),
                        Infolists\Components\TextEntry::make('balance_amount')
                            ->label('Outstanding Balance')
                            ->money('NGN')
                            ->color(fn ($state) => $state > 0 ? 'warning' : 'success'),
                    ])->columns(2),

                Infolists\Components\Section::make('Additional Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('notes')
                            ->label('Notes')
                            ->columnSpanFull(),
                    ])
                    ->visible(fn ($record) => !empty($record->notes)),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'view' => Pages\ViewStudent::route('/{record}'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('admission_status', 'admitted')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with(['course']);
    }
}