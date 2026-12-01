<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ConsultationResource\Pages;
use App\Models\Consultation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ConsultationResource extends Resource
{
    protected static ?string $model = Consultation::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationLabel = 'Consultations';
    protected static ?string $navigationGroup = 'Enquiries';
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'pending')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string|array|null
    {
        return 'warning';
    }

    /* ── Form ── */
    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Contact Details')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('full_name')
                        ->label('Full Name')
                        ->required()
                        ->maxLength(120),

                    Forms\Components\TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->maxLength(180),

                    Forms\Components\TextInput::make('phone')
                        ->label('Phone')
                        ->tel()
                        ->required()
                        ->maxLength(30),

                    Forms\Components\Select::make('referral_source')
                        ->label('How They Found Us')
                        ->options([
                            'instagram' => 'Instagram',
                            'facebook'  => 'Facebook',
                            'tiktok'    => 'TikTok',
                            'google'    => 'Google',
                            'friend'    => 'A Friend',
                            'website'   => 'Website',
                            'other'     => 'Other',
                        ])
                        ->nullable(),
                ]),

            Forms\Components\Section::make('Appointment')
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('consultation_date')
                        ->label('Date')
                        ->required()
                        ->minDate(now()->toDateString())
                        ->native(false)
                        ->displayFormat('D, d M Y'),

                    Forms\Components\Select::make('consultation_time')
                        ->label('Time')
                        ->required()
                        ->options(self::timeSlots())
                        ->native(false),

                    Forms\Components\Select::make('interest')
                        ->label('Area of Interest')
                        ->required()
                        ->options(Consultation::interestLabels())
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Message & Status')
                ->schema([
                    Forms\Components\Textarea::make('message')
                        ->label('Message')
                        ->rows(4)
                        ->maxLength(1000)
                        ->nullable(),

                    Forms\Components\Select::make('status')
                        ->label('Status')
                        ->required()
                        ->options([
                            'pending'   => 'Pending',
                            'confirmed' => 'Confirmed',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                        ])
                        ->default('pending')
                        ->native(false),
                ]),
        ]);
    }

    /* ── Table ── */
    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->color('primary'),

                Tables\Columns\TextColumn::make('phone')
                    ->label('Phone')
                    ->copyable(),

                Tables\Columns\TextColumn::make('consultation_date')
                    ->label('Date')
                    ->date('D, d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('consultation_time')
                    ->label('Time')
                    ->formatStateUsing(fn ($state) => \Carbon\Carbon::createFromFormat('H:i:s', $state)->format('g:i A')),

                Tables\Columns\TextColumn::make('interest')
                    ->label('Interest')
                    ->formatStateUsing(fn ($state) => Consultation::interestLabels()[$state] ?? $state)
                    ->badge()
                    ->color('info'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'confirmed',
                        'info'    => 'completed',
                        'danger'  => 'cancelled',
                    ])
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending'   => 'Pending',
                        'confirmed' => 'Confirmed',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),

                Tables\Filters\SelectFilter::make('interest')
                    ->options(Consultation::interestLabels()),

                Tables\Filters\Filter::make('upcoming')
                    ->label('Upcoming Only')
                    ->query(fn (Builder $q) => $q->where('consultation_date', '>=', now()->toDateString()))
                    ->toggle(),
            ])
            ->actions([
                Tables\Actions\Action::make('confirm')
                    ->label('Confirm')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Consultation $r) => $r->status === 'pending')
                    ->requiresConfirmation()
                    ->action(fn (Consultation $r) => $r->update(['status' => 'confirmed'])),

                Tables\Actions\Action::make('cancel')
                    ->label('Cancel')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Consultation $r) => in_array($r->status, ['pending', 'confirmed']))
                    ->requiresConfirmation()
                    ->action(fn (Consultation $r) => $r->update(['status' => 'cancelled'])),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('markConfirmed')
                        ->label('Mark as Confirmed')
                        ->icon('heroicon-o-check')
                        ->action(fn ($records) => $records->each->update(['status' => 'confirmed'])),
                    Tables\Actions\BulkAction::make('markCompleted')
                        ->label('Mark as Completed')
                        ->icon('heroicon-o-flag')
                        ->action(fn ($records) => $records->each->update(['status' => 'completed'])),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListConsultations::route('/'),
            'create' => Pages\CreateConsultation::route('/create'),
            'edit'   => Pages\EditConsultation::route('/{record}/edit'),
        ];
    }

    /* ── Helpers ── */
    private static function timeSlots(): array
    {
        $slots = [];
        $start = \Carbon\Carbon::createFromTime(10, 0);
        $end   = \Carbon\Carbon::createFromTime(15, 0);
        while ($start <= $end) {
            $slots[$start->format('H:i')] = $start->format('g:i A');
            $start->addMinutes(30);
        }
        return $slots;
    }
}