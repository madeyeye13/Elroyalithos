<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseEnrollmentResource\Pages;
use App\Models\CourseEnrollment;
use App\Models\ECourse;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CourseEnrollmentResource extends Resource
{
    protected static ?string $model = CourseEnrollment::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'E-Learning';

    protected static ?string $navigationLabel = 'Enrollments';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('e_course_id')
                    ->label('Course')
                    ->options(ECourse::pluck('title', 'id'))
                    ->required()
                    ->searchable(),

                Forms\Components\Select::make('user_id')
                    ->label('Student')
                    ->options(User::pluck('name', 'id'))
                    ->required()
                    ->searchable(),

                Forms\Components\TextInput::make('paid_amount')
                    ->label('Amount Paid')
                    ->numeric()
                    ->required(),

                Forms\Components\Select::make('paid_currency')
                    ->label('Currency')
                    ->options([
                        'NGN' => 'Nigerian Naira (₦)',
                        'USD' => 'US Dollar ($)',
                        'GBP' => 'British Pound (£)',
                        'EUR' => 'Euro (€)',
                        'GHS' => 'Ghana Cedis (₵)',
                    ])
                    ->required(),

                Forms\Components\Select::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('payment_reference')
                    ->label('Payment Reference'),

                Forms\Components\DateTimePicker::make('enrolled_at')
                    ->label('Enrollment Date')
                    ->default(now()),

                Forms\Components\DateTimePicker::make('completed_at')
                    ->label('Completion Date'),

                Forms\Components\TextInput::make('progress_percentage')
                    ->label('Progress (%)')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('formatted_paid_amount')
                    ->label('Amount Paid')
                    ->sortable('paid_amount'),

                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'completed' => 'success',
                        'failed' => 'danger',
                        'refunded' => 'gray',
                    }),

                Tables\Columns\TextColumn::make('progress_percentage')
                    ->label('Progress')
                    ->formatStateUsing(fn ($state) => $state . '%')
                    ->sortable(),

                Tables\Columns\TextColumn::make('enrolled_at')
                    ->label('Enrolled')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\IconColumn::make('completed_at')
                    ->label('Completed')
                    ->boolean()
                    ->getStateUsing(fn ($record) => !is_null($record->completed_at)),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('e_course_id')
                    ->label('Course')
                    ->options(ECourse::pluck('title', 'id')),

                Tables\Filters\SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'completed' => 'Completed',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),

                Tables\Filters\Filter::make('completed')
                    ->label('Completed Courses')
                    ->query(fn ($query) => $query->whereNotNull('completed_at')),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourseEnrollments::route('/'),
            'create' => Pages\CreateCourseEnrollment::route('/create'),
            'view' => Pages\ViewCourseEnrollment::route('/{record}'),
            'edit' => Pages\EditCourseEnrollment::route('/{record}/edit'),
        ];
    }
}
