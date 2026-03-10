<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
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
use Carbon\Carbon;


class PaymentResource extends Resource
{
    protected static ?string $model = CourseRegistration::class;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    
    protected static ?string $navigationLabel = 'Payments';
    
    protected static ?string $modelLabel = 'Payment';
    
    protected static ?string $pluralModelLabel = 'Payments';

    protected static ?string $navigationGroup = 'Academy';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Student Information')
                    ->schema([
                        Forms\Components\TextInput::make('full_name')
                            ->required()
                            ->disabled(),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->disabled(),
                        Forms\Components\Select::make('course_id')
                            ->relationship('course', 'title')
                            ->disabled(),
                    ])->columns(3),

                Forms\Components\Section::make('Payment Details')
                    ->schema([
                        Forms\Components\TextInput::make('course_fee')
                            ->numeric()
                            ->prefix('₦')
                            ->disabled(),
                        Forms\Components\TextInput::make('discounted_price')
                            ->numeric()
                            ->prefix('₦')
                            ->disabled(),
                        Forms\Components\TextInput::make('total_amount')
                            ->numeric()
                            ->prefix('₦')
                            ->disabled(),
                        Forms\Components\TextInput::make('amount_to_pay')
                            ->numeric()
                            ->prefix('₦')
                            ->disabled(),
                        Forms\Components\TextInput::make('paid_amount')
                            ->numeric()
                            ->prefix('₦')
                            ->disabled(),
                        Forms\Components\TextInput::make('balance_amount')
                            ->numeric()
                            ->prefix('₦')
                            ->disabled(),
                    ])->columns(3),

                Forms\Components\Section::make('Payment Status')
                    ->schema([
                        Forms\Components\Select::make('payment_status')
                            ->options([
                                'pending' => 'Pending',
                                'paid' => 'Paid',
                                'failed' => 'Failed',
                                'refunded' => 'Refunded',
                            ])
                            ->required(),
                        Forms\Components\Select::make('payment_type')
                            ->options([
                                'full' => 'Full Payment',
                                'upfront' => '70% Upfront Payment',
                            ])
                            ->disabled(),
                        Forms\Components\TextInput::make('paystack_reference')
                            ->disabled(),
                        Forms\Components\DateTimePicker::make('payment_completed_at')
                            ->disabled(),
                    ])->columns(2),

                Forms\Components\Section::make('Notes')
                    ->schema([
                        Forms\Components\Textarea::make('notes')
                            ->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'full' => 'success',
                        'upfront' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'full' => 'Full Payment',
                        'upfront' => '70% Upfront',
                        default => $state,
                    }),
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
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->money('NGN')
                    ->sortable(),
                Tables\Columns\TextColumn::make('amount_to_pay')
                    ->label('Amount to Pay')
                    ->money('NGN')
                    ->sortable(),
                Tables\Columns\TextColumn::make('paid_amount')
                    ->label('Paid Amount')
                    ->money('NGN')
                    ->sortable(),
                Tables\Columns\TextColumn::make('balance_amount')
                    ->label('Balance')
                    ->money('NGN')
                    ->sortable()
                    ->color(fn ($state) => $state > 0 ? 'warning' : 'success'),
                Tables\Columns\TextColumn::make('payment_completed_at')
                    ->label('Payment Date')
                    ->dateTime('M d, Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registered')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'paid' => 'Paid',
                        'failed' => 'Failed',
                        'refunded' => 'Refunded',
                    ]),
                SelectFilter::make('payment_type')
                    ->options([
                        'full' => 'Full Payment',
                        'upfront' => '70% Upfront Payment',
                    ]),
                SelectFilter::make('course_id')
                    ->relationship('course', 'title')
                    ->label('Course'),
                Filter::make('has_balance')
                    ->query(fn (Builder $query): Builder => $query->where('balance_amount', '>', 0))
                    ->label('Has Outstanding Balance'),
                Filter::make('payment_date_range')
                    ->form([
                        DatePicker::make('payment_from')
                            ->label('Payment From'),
                        DatePicker::make('payment_until')
                            ->label('Payment Until'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['payment_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_completed_at', '>=', $date),
                            )
                            ->when(
                                $data['payment_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('payment_completed_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['payment_from'] ?? null) {
                            $indicators['payment_from'] = 'Payment from ' . Carbon::parse($data['payment_from'])->toFormattedDateString();
                        }
                        if ($data['payment_until'] ?? null) {
                            $indicators['payment_until'] = 'Payment until ' . Carbon::parse($data['payment_until'])->toFormattedDateString();
                        }
                        return $indicators;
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
                Infolists\Components\Section::make('Student Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('full_name')
                            ->label('Full Name'),
                        Infolists\Components\TextEntry::make('email')
                            ->label('Email'),
                        Infolists\Components\TextEntry::make('phone_number')
                            ->label('Phone Number'),
                        Infolists\Components\TextEntry::make('course.title')
                            ->label('Course'),
                    ])->columns(2),

                Infolists\Components\Section::make('Payment Summary')
                    ->schema([
                        Infolists\Components\TextEntry::make('payment_type')
                            ->label('Payment Type')
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'full' => 'Full Payment',
                                'upfront' => '70% Upfront Payment',
                                default => $state,
                            })
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'full' => 'success',
                                'upfront' => 'warning',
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
                        Infolists\Components\TextEntry::make('course_fee')
                            ->label('Course Fee')
                            ->money('NGN'),
                        Infolists\Components\TextEntry::make('discounted_price')
                            ->label('Discounted Price')
                            ->money('NGN')
                            ->visible(fn ($record) => $record->discounted_price > 0),
                        Infolists\Components\TextEntry::make('registration_fee')
                            ->label('Registration Fee')
                            ->money('NGN'),
                        Infolists\Components\TextEntry::make('hostel_fee')
                            ->label('Hostel Fee')
                            ->money('NGN')
                            ->visible(fn ($record) => $record->include_hostel),
                        Infolists\Components\TextEntry::make('total_amount')
                            ->label('Total Amount')
                            ->money('NGN')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('amount_to_pay')
                            ->label('Amount to Pay')
                            ->money('NGN')
                            ->weight('bold'),
                        Infolists\Components\TextEntry::make('paid_amount')
                            ->label('Paid Amount')
                            ->money('NGN'),
                        Infolists\Components\TextEntry::make('balance_amount')
                            ->label('Outstanding Balance')
                            ->money('NGN')
                            ->color(fn ($state) => $state > 0 ? 'warning' : 'success'),
                    ])->columns(3),

                Infolists\Components\Section::make('Payment Details')
                    ->schema([
                        Infolists\Components\TextEntry::make('paystack_reference')
                            ->label('Payment Reference'),
                        Infolists\Components\TextEntry::make('payment_completed_at')
                            ->label('Payment Date')
                            ->dateTime('M d, Y H:i A'),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Registration Date')
                            ->dateTime('M d, Y H:i A'),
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
            'index' => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'view' => Pages\ViewPayment::route('/{record}'),
            'edit' => Pages\EditPayment::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('payment_status', 'pending')->count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getNavigationBadge() > 0 ? 'warning' : 'success';
    }
}