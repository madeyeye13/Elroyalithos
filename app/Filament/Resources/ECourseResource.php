<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ECourseResource\Pages;
use App\Models\ECourse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Actions\Action;
use Filament\Notifications\Notification;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;

class ECourseResource extends Resource
{
    protected static ?string $model = ECourse::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'E-Learning';

    protected static ?string $navigationLabel = 'Courses';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Course Details')
                    ->tabs([
                        // Basic Information Tab
                        Tabs\Tab::make('Basic Information')
                            ->schema([
                                Section::make('Course Details')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (string $operation, $state, Forms\Set $set) {
                                                        if ($operation !== 'create') {
                                                            return;
                                                        }
                                                        $set('slug', Str::slug($state));
                                                    }),

                                                Forms\Components\TextInput::make('slug')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->unique(ECourse::class, 'slug', ignoreRecord: true),
                                            ]),

                                        Forms\Components\Textarea::make('description')
                                            ->required()
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        Forms\Components\RichEditor::make('extended_description')
                                            ->toolbarButtons([
                                                'bold',
                                                'italic',
                                                'underline',
                                                'bulletList',
                                                'orderedList',
                                                'link',
                                                'heading',
                                            ])
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Instructor Information')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('instructor_name')
                                                    ->required()
                                                    ->maxLength(255),

                                                Forms\Components\FileUpload::make('instructor_avatar')
                                                    ->image()
                                                    ->directory('instructors/avatars')
                                                    ->visibility('public'),
                                            ]),
                                    ]),

                                Section::make('Course Media')
                                    ->schema([
                                        Forms\Components\FileUpload::make('course_image')
                                            ->image()
                                            ->directory('courses/images')
                                            ->visibility('public')
                                            ->required(),
                                    ]),
                            ]),

                        // Pricing Tab
                        Tabs\Tab::make('Pricing')
                            ->schema([
                                Section::make('Course Pricing')
                                    ->description('Set the primary price and currency. Other currencies will be calculated automatically.')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                Forms\Components\Select::make('currency')
                                                    ->options([
                                                        'NGN' => 'Nigerian Naira (₦)',
                                                        'USD' => 'US Dollar ($)',
                                                        'GBP' => 'British Pound (£)',
                                                        'EUR' => 'Euro (€)',
                                                        'GHS' => 'Ghana Cedis (₵)',
                                                    ])
                                                    ->default('NGN')
                                                    ->required()
                                                    ->live(),

                                                Forms\Components\TextInput::make('price')
                                                    ->numeric()
                                                    ->required()
                                                    ->prefix(function (Forms\Get $get) {
                                                        $currency = $get('currency') ?? 'NGN';
                                                        return ECourse::CURRENCY_SYMBOLS[$currency] ?? $currency;
                                                    }),

                                                Forms\Components\TextInput::make('original_price')
                                                    ->numeric()
                                                    ->prefix(function (Forms\Get $get) {
                                                        $currency = $get('currency') ?? 'NGN';
                                                        return ECourse::CURRENCY_SYMBOLS[$currency] ?? $currency;
                                                    })
                                                    ->helperText('Optional: Set original price if course is discounted'),
                                            ]),

                                        Forms\Components\Actions::make([
                                            Action::make('update_currency_rates')
                                                ->label('Update Currency Conversions')
                                                ->icon('heroicon-o-currency-dollar')
                                                ->color('success')
                                                ->action(function (ECourse $record, Forms\Set $set) {
                                                    try {
                                                        $exchangeRates = self::fetchExchangeRates();
                                                        $record->updatePriceConversions($exchangeRates);
                                                        
                                                        Notification::make()
                                                            ->title('Currency conversions updated successfully')
                                                            ->success()
                                                            ->send();
                                                    } catch (\Exception $e) {
                                                        Notification::make()
                                                            ->title('Failed to update currency conversions')
                                                            ->body($e->getMessage())
                                                            ->danger()
                                                            ->send();
                                                    }
                                                })
                                                ->visible(fn ($record) => $record && $record->exists),
                                        ])
                                        ->columnSpanFull(),

                                        // Display current conversions
                                        Forms\Components\Placeholder::make('current_conversions')
                                            ->label('Current Price Conversions')
                                            ->content(function (ECourse $record = null) {
                                                if (!$record || !$record->price_conversions) {
                                                    return 'No conversions available. Save the course first, then click "Update Currency Conversions".';
                                                }

                                                $conversions = [];
                                                foreach ($record->price_conversions as $currency => $price) {
                                                    $symbol = ECourse::CURRENCY_SYMBOLS[$currency] ?? $currency;
                                                    $decimals = in_array($currency, ['NGN', 'GHS']) ? 0 : 2;
                                                    $conversions[] = "{$currency}: {$symbol} " . number_format($price, $decimals);
                                                }

                                                return implode(' | ', $conversions);
                                            })
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // SEO Tab - Simple Fix
Tabs\Tab::make('SEO & Marketing')
    ->schema([
        Section::make('SEO Settings')
            ->description('SEO fields are auto-generated but can be customized')
            ->schema([
                Forms\Components\TextInput::make('meta_title')
                    ->maxLength(60)
                    ->helperText('Recommended: 50-60 characters'),

                Forms\Components\Textarea::make('meta_description')
                    ->rows(3)
                    ->maxLength(160)
                    ->helperText('Recommended: 150-160 characters'),

                Forms\Components\TextInput::make('meta_keywords')
                    ->helperText('Comma-separated keywords'),

                Forms\Components\FileUpload::make('og_image')
                    ->image()
                    ->directory('courses/og-images')
                    ->visibility('public')
                    ->helperText('Recommended: 1200x630px for social media sharing'),

                Forms\Components\Actions::make([
                    Action::make('regenerate_seo')
                        ->label('Regenerate SEO Fields')
                        ->icon('heroicon-o-arrow-path')
                        ->color('info')
                        ->hidden(fn (?ECourse $record) => $record === null) // Hide during creation
                        ->action(function (ECourse $record, Forms\Set $set) {
                            $record->generateSeoFields();
                            $record->save();
                            
                            // Update form fields
                            $set('meta_title', $record->meta_title);
                            $set('meta_description', $record->meta_description);
                            $set('meta_keywords', $record->meta_keywords);
                            
                            Notification::make()
                                ->title('SEO fields regenerated successfully')
                                ->success()
                                ->send();
                        }),
                ])
                ->columnSpanFull(),
            ]),

        Section::make('Course Status')
            ->schema([
                Grid::make(2)
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Active')
                            ->default(true),

                        Forms\Components\Toggle::make('is_featured')
                            ->label('Featured Course'),
                    ]),
            ]),
    ]),

                        // Analytics Tab
                        Tabs\Tab::make('Analytics')
                            ->schema([
                                Section::make('Course Statistics')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('rating')
                                                    ->numeric()
                                                    ->step(0.1)
                                                    ->minValue(0)
                                                    ->maxValue(5)
                                                    ->disabled()
                                                    ->helperText('Auto-calculated from reviews'),

                                                Forms\Components\TextInput::make('rating_count')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->helperText('Auto-calculated from reviews'),

                                                Forms\Components\TextInput::make('total_duration')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->suffix('minutes')
                                                    ->helperText('Auto-calculated from modules'),
                                            ]),
                                    ]),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('course_image')
                    ->label('Image')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(50),

                Tables\Columns\TextColumn::make('instructor_name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('formatted_price')
                    ->label('Price')
                    ->sortable('price'),

                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn ($state) => $state ? number_format($state, 1) . '/5' : 'No ratings')
                    ->sortable(),

                Tables\Columns\TextColumn::make('enrollments_count')
                    ->label('Enrollments')
                    ->counts('completedEnrollments')
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Featured')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('All courses')
                    ->trueLabel('Active courses')
                    ->falseLabel('Inactive courses'),

                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Featured'),

                Tables\Filters\SelectFilter::make('currency')
                    ->options([
                        'NGN' => 'Nigerian Naira',
                        'USD' => 'US Dollar',
                        'GBP' => 'British Pound',
                        'EUR' => 'Euro',
                        'GHS' => 'Ghana Cedis',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                
                Tables\Actions\Action::make('update_seo')
                    ->label('Update SEO')
                    ->icon('heroicon-o-magnifying-glass')
                    ->color('info')
                    ->action(function (ECourse $record) {
                        $record->generateSeoFields();
                        $record->save();
                        
                        Notification::make()
                            ->title('SEO updated successfully')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('update_currencies')
                    ->label('Update Currencies')
                    ->icon('heroicon-o-currency-dollar')
                    ->color('success')
                    ->action(function (ECourse $record) {
                        try {
                            $exchangeRates = self::fetchExchangeRates();
                            $record->updatePriceConversions($exchangeRates);
                            
                            Notification::make()
                                ->title('Currency conversions updated')
                                ->success()
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Failed to update currencies')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    Tables\Actions\BulkAction::make('update_seo_bulk')
                        ->label('Update SEO for Selected')
                        ->icon('heroicon-o-magnifying-glass')
                        ->color('info')
                        ->action(function ($records) {
                            foreach ($records as $record) {
                                $record->generateSeoFields();
                                $record->save();
                            }
                            
                            Notification::make()
                                ->title('SEO updated for ' . count($records) . ' courses')
                                ->success()
                                ->send();
                        }),

                    Tables\Actions\BulkAction::make('update_currencies_bulk')
                        ->label('Update Currencies for Selected')
                        ->icon('heroicon-o-currency-dollar')
                        ->color('success')
                        ->action(function ($records) {
                            try {
                                $exchangeRates = self::fetchExchangeRates();
                                
                                foreach ($records as $record) {
                                    $record->updatePriceConversions($exchangeRates);
                                }
                                
                                Notification::make()
                                    ->title('Currencies updated for ' . count($records) . ' courses')
                                    ->success()
                                    ->send();
                            } catch (\Exception $e) {
                                Notification::make()
                                    ->title('Failed to update currencies')
                                    ->body($e->getMessage())
                                    ->danger()
                                    ->send();
                            }
                        }),
                ]),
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
            'index' => Pages\ListECourses::route('/'),
            'create' => Pages\CreateECourse::route('/create'),
            'view' => Pages\ViewECourse::route('/{record}'),
            'edit' => Pages\EditECourse::route('/{record}/edit'),
        ];
    }

    /**
     * Fetch exchange rates from ExchangeAPI
     */
    private static function fetchExchangeRates(): array
    {
        $apiKey = config('services.exchange_api.key');
        $baseCurrency = 'NGN'; // You can make this configurable
        
        if (!$apiKey) {
            throw new \Exception('ExchangeAPI key not configured');
        }

        $response = Http::get("https://v6.exchangerate-api.com/v6/{$apiKey}/latest/{$baseCurrency}");

        if (!$response->successful()) {
            throw new \Exception('Failed to fetch exchange rates from API');
        }

        $data = $response->json();
        
        if ($data['result'] !== 'success') {
            throw new \Exception('Exchange API returned an error: ' . ($data['error-type'] ?? 'Unknown error'));
        }

        $rates = $data['conversion_rates'];
        $exchangeRates = [];

        // Create rate pairs for all supported currencies
        foreach (ECourse::SUPPORTED_CURRENCIES as $currency) {
            if ($currency !== $baseCurrency && isset($rates[$currency])) {
                $exchangeRates["{$baseCurrency}_{$currency}"] = $rates[$currency];
            }
        }

        return $exchangeRates;
    }
}