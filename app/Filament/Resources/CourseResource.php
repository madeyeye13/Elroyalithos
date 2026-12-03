<?php

namespace App\Filament\Resources;

use App\Models\Course;
use App\Models\Currency;
use App\Services\SeoHelperService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\ViewAction;
use App\Filament\Resources\CourseResource\Pages;

class CourseResource extends Resource
{
    protected static ?string $model = Course::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    
    protected static ?string $navigationLabel = 'Courses';
    
    protected static ?string $navigationGroup = 'Academy';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Course Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Course Title')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                        if (!$get('slug')) {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),
                                    
                                TextInput::make('slug')
                                    ->label('Course Slug')
                                    ->disabled()
                                    ->dehydrated()
                                    ->maxLength(255),
                            ]),
                            
                        Grid::make([
                            'default' => 1,
                            'md' => 12,
                        ])
                            ->schema([
                                Textarea::make('short_description')
                                    ->label('Short Description')
                                    ->rows(3)
                                    ->maxLength(200)
                                    ->helperText('Brief description for course cards and previews (max 200 characters)')
                                    ->columnSpan([
                                        'default' => 1,
                                        'md' => 11,
                                    ]),
                                    
                                Forms\Components\Actions::make([
                                    Action::make('generate_short_desc')
                                        ->icon('heroicon-o-sparkles')
                                        ->color('primary')
                                        ->size('sm')
                                        ->tooltip('Generate short description')
                                        ->action(function (Get $get, Set $set) {
                                            $title = $get('title');
                                            if ($title) {
                                                $shortDesc = SeoHelperService::generateShortDescription($title);
                                                $set('short_description', $shortDesc);
                                            }
                                        }),
                                ])
                                ->columnSpan([
                                    'default' => 1,
                                    'md' => 1,
                                ])
                                ->alignEnd(),
                            ]),
                            
                        Grid::make([
                            'default' => 1,
                            'md' => 12,
                        ])
                            ->schema([
                                RichEditor::make('description')
                                    ->label('Full Description')
                                    ->required()
                                    ->columnSpan([
                                        'default' => 1,
                                        'md' => 11,
                                    ]),
                                    
                                Forms\Components\Actions::make([
                                    Action::make('generate_full_desc')
                                        ->icon('heroicon-o-sparkles')
                                        ->color('primary')
                                        ->size('sm')
                                        ->tooltip('Generate full description')
                                        ->action(function (Get $get, Set $set) {
                                            $title = $get('title');
                                            if ($title) {
                                                $fullDesc = SeoHelperService::generateFullDescription($title);
                                                $set('description', $fullDesc);
                                            }
                                        }),
                                ])
                                ->columnSpan([
                                    'default' => 1,
                                    'md' => 1,
                                ])
                                ->alignEnd(),
                            ]),
                            
                        FileUpload::make('image')
                            ->label('Course Image')
                            ->image()
                            ->directory('courses')
                            // Large phone photos are scaled down in the browser before upload
                            ->imageResizeMode('contain')
                            ->imageResizeTargetWidth('2000')
                            ->imageResizeTargetHeight('2000')
                            ->imageResizeUpscale(false)
                            ->maxSize(10240), // 10 MB

                        TextInput::make('duration_weeks')
                            ->label('Duration')
                            ->required()
                            ->helperText('e.g., "8 weeks", "3 months", "6-12 months"'),
                    ]),

                Section::make('Course Content')
                    ->schema([
                        RichEditor::make('outline')
                            ->label('Course Outline')
                            ->required()
                            ->helperText('Enter the complete course outline content here')
                            ->columnSpanFull(),
                    ]),

                Section::make('Package Setup')
                    ->description('Choose whether this course is sold as Basic + Premium packages, or as one programme fee.')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('package_mode')
                                    ->label('Package Type')
                                    ->options([
                                        'both' => 'Basic + Premium packages',
                                        'single' => 'Single programme fee (one package)',
                                    ])
                                    ->default('both')
                                    ->required()
                                    ->live(),

                                TextInput::make('package_name')
                                    ->label('Package Name')
                                    ->placeholder('Programme Fee')
                                    ->helperText('Shown at checkout for single-fee courses')
                                    ->visible(fn (Get $get) => $get('package_mode') === 'single'),
                            ]),

                        Forms\Components\TagsInput::make('package_includes')
                            ->label('Uniform Package Includes')
                            ->placeholder('Add an item and press Enter')
                            ->helperText('Listed under the fee table on the course page and at checkout')
                            ->reorderable()
                            ->visible(fn (Get $get) => $get('package_mode') === 'single'),

                        RichEditor::make('pricing_notes')
                            ->label('Notes Under the Fees')
                            ->helperText('Shown on the course page below the fee table, e.g. "Why Choose El Royalithos" and important notes. Headings display in capital letters.')
                            ->toolbarButtons(['bold', 'italic', 'h3', 'bulletList', 'orderedList', 'link', 'undo', 'redo'])
                            ->columnSpanFull(),
                    ]),

                Section::make('Base Pricing (NGN)')
                    ->description('Set base pricing in Nigerian Naira for both packages. Additional currencies can be configured below.')
                    ->schema([
                        Section::make('Basic Package (NGN)')
                            ->heading(fn (Get $get) => $get('package_mode') === 'single' ? 'Programme Fee (NGN)' : 'Basic Package (NGN)')
                            ->description('Tuition/course fee + Registration fee + Uniform fee (optional)')
                            ->schema([
                                Grid::make(4)
                                    ->schema([
                                        TextInput::make('course_fee')
                                            ->label(fn (Get $get) => $get('package_mode') === 'single' ? 'Tuition Fee (₦)' : 'Course Fee (₦)')
                                            ->numeric()
                                            ->required()
                                            ->minValue(0)
                                            ->prefix('₦')
                                            ->helperText('Basic package course fee'),
                                            
                                        TextInput::make('registration_fee')
                                            ->label('Registration Fee (₦)')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->prefix('₦')
                                            ->helperText('Basic package registration fee'),
                                            
                                        TextInput::make('uniform_fee')
                                            ->label('Uniform Fee (₦)')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->prefix('₦')
                                            ->helperText('0 = no separate uniform line'),

                                        TextInput::make('discounted_price')
                                            ->label(fn (Get $get) => $get('package_mode') === 'single' ? 'Discounted Tuition Fee (₦)' : 'Discounted Course Fee (₦)')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->prefix('₦')
                                            ->helperText('Leave empty or 0 if no discount'),
                                    ]),
                            ]),

                        Section::make('Premium Package (NGN)')
                            ->visible(fn (Get $get) => $get('package_mode') !== 'single')
                            ->description('All-inclusive package pricing')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('premium_package_fee')
                                            ->label('Premium Package Fee (₦)')
                                            ->numeric()
                                            ->default(0)
                                            ->required(fn (Get $get) => $get('package_mode') !== 'single')
                                            ->minValue(0)
                                            ->prefix('₦')
                                            ->helperText('All-inclusive premium package price'),
                                            
                                        TextInput::make('premium_discounted_price')
                                            ->label('Discounted Premium Fee (₦)')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->prefix('₦')
                                            ->helperText('Leave empty or 0 if no discount'),
                                    ]),
                            ]),

                        Section::make('Additional Options (NGN)')
                            ->description('Optional fees for both packages')
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        TextInput::make('hostel_fee')
                                            ->label('Basic Hostel Fee (₦)')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->prefix('₦')
                                            ->helperText('Hostel fee for basic package'),
                                            
                                        TextInput::make('premium_hostel_fee')
                                            ->visible(fn (Get $get) => $get('package_mode') !== 'single')
                                            ->label('Premium Hostel Fee (₦)')
                                            ->numeric()
                                            ->default(0)
                                            ->minValue(0)
                                            ->prefix('₦')
                                            ->helperText('Hostel fee for premium package'),
                                    ]),
                            ]),
                    ]),

                Section::make('Multi-Currency Pricing')
                    ->description('Set pricing for different currencies for both packages. Leave empty to use base NGN pricing with exchange rates.')
                    ->collapsible()
                    ->schema([
                        Repeater::make('coursePrices')
                            ->relationship('coursePrices')
                            ->label('Currency Pricing')
                            ->schema([
                                Grid::make(6)
                                    ->schema([
                                        Select::make('currency_id')
                                            ->label('Currency')
                                            ->options(Currency::active()->pluck('name', 'id'))
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->distinct()
                                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                            ->live()
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                                if ($state) {
                                                    $currency = Currency::find($state);
                                                    if ($currency) {
                                                        $set('currency_code', $currency->code);
                                                        $set('currency_symbol', $currency->symbol);
                                                    }
                                                }
                                            })
                                            ->columnSpan(2),

                                        TextInput::make('currency_code')
                                            ->label('Code')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->columnSpan(1),

                                        TextInput::make('currency_symbol')
                                            ->label('Symbol')
                                            ->disabled()
                                            ->dehydrated(false)
                                            ->columnSpan(1),

                                        Forms\Components\Actions::make([
                                            Action::make('auto_convert')
                                                ->label('Auto Convert')
                                                ->icon('heroicon-o-calculator')
                                                ->color('primary')
                                                ->size('sm')
                                                ->tooltip('Auto-convert from NGN base prices')
                                                ->action(function (Get $get, Set $set) {
                                                    $currencyId = $get('currency_id');
                                                    if (!$currencyId) return;
                                                    
                                                    $currency = Currency::find($currencyId);
                                                    if (!$currency) return;
                                                    
                                                    // Get base NGN prices from the form
                                                    $baseCourse = floatval($get('../../course_fee') ?? 0);
                                                    $baseRegistration = floatval($get('../../registration_fee') ?? 0);
                                                    $baseUniform = floatval($get('../../uniform_fee') ?? 0);
                                                    $basePremium = floatval($get('../../premium_package_fee') ?? 0);
                                                    $baseHostel = floatval($get('../../hostel_fee') ?? 0);
                                                    $basePremiumHostel = floatval($get('../../premium_hostel_fee') ?? 0);
                                                    $baseDiscounted = floatval($get('../../discounted_price') ?? 0);
                                                    $basePremiumDiscounted = floatval($get('../../premium_discounted_price') ?? 0);
                                                    
                                                    // Convert using exchange rate
                                                    $exchangeRate = floatval($currency->exchange_rate ?? 1);
                                                    
                                                    $convert = fn (float $amount) => $amount > 0 ? round($amount / $exchangeRate, 2) : 0;

                                                    $set('course_fee', $convert($baseCourse));
                                                    $set('registration_fee', $convert($baseRegistration));
                                                    $set('uniform_fee', $convert($baseUniform));
                                                    $set('premium_package_fee', $convert($basePremium));
                                                    $set('hostel_fee', $convert($baseHostel));
                                                    $set('premium_hostel_fee', $convert($basePremiumHostel));
                                                    $set('discounted_price', $convert($baseDiscounted));
                                                    $set('premium_discounted_price', $convert($basePremiumDiscounted));
                                                    
                                                    // Trigger calculations after conversion
                                                    self::updatePackageCalculations($get, $set);
                                                }),
                                        ])
                                        ->columnSpan(2)
                                        ->alignEnd(),
                                    ]),

                                Section::make('Basic Package Pricing')
                                    ->description('Course/tuition fee + Registration fee + Uniform fee + Optional hostel')
                                    ->schema([
                                        Grid::make(5)
                                            ->schema([
                                                TextInput::make('course_fee')
                                                    ->label('Course Fee')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->live()
                                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                                        self::updatePackageCalculations($get, $set);
                                                    }),

                                                TextInput::make('registration_fee')
                                                    ->label('Registration Fee')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->live()
                                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                                        self::updatePackageCalculations($get, $set);
                                                    }),

                                                TextInput::make('uniform_fee')
                                                    ->label('Uniform Fee')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->live()
                                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                                        self::updatePackageCalculations($get, $set);
                                                    }),

                                                TextInput::make('discounted_price')
                                                    ->label('Discounted Course Fee')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->helperText('Leave empty or 0 if no discount')
                                                    ->live()
                                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                                        self::updatePackageCalculations($get, $set);
                                                    }),

                                                TextInput::make('hostel_fee')
                                                    ->label('Hostel Fee (Optional)')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->helperText('Additional accommodation cost'),
                                            ]),
                                    ])
                                    ->columnSpanFull(),

                                Section::make('Premium Package Pricing')
                                    ->description('All-inclusive package with optional discount and hostel')
                                    ->visible(fn (Get $get) => $get('../../package_mode') !== 'single')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                TextInput::make('premium_package_fee')
                                                    ->label('Premium Package Fee')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->helperText('All-inclusive price')
                                                    ->live()
                                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                                        self::updatePackageCalculations($get, $set);
                                                    }),

                                                TextInput::make('premium_discounted_price')
                                                    ->label('Discounted Premium Fee')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->helperText('Leave empty or 0 if no discount')
                                                    ->live()
                                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                                        self::updatePackageCalculations($get, $set);
                                                    }),

                                                TextInput::make('premium_hostel_fee')
                                                    ->label('Premium Hostel Fee')
                                                    ->numeric()
                                                    ->default(0)
                                                    ->minValue(0)
                                                    ->step(0.01)
                                                    ->helperText('Hostel for premium package'),
                                            ]),
                                    ])
                                    ->columnSpanFull(),

                                Section::make('Package Totals & Status')
                                    ->schema([
                                        Grid::make(5)
                                            ->schema([
                                                TextInput::make('basic_package_total')
                                                    ->label('Basic Total')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->dehydrated(false)
                                                    ->helperText('Auto-calculated'),

                                                TextInput::make('basic_upfront_70')
                                                    ->label('Basic 70% Upfront')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->dehydrated(false)
                                                    ->helperText('Auto-calculated'),

                                                TextInput::make('premium_package_total')
                                                    ->label('Premium Total')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->dehydrated(false)
                                                    ->helperText('Auto-calculated'),

                                                TextInput::make('premium_upfront_70')
                                                    ->label('Premium 70% Upfront')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->dehydrated(false)
                                                    ->helperText('Auto-calculated'),

                                                Toggle::make('is_active')
                                                    ->label('Active for this Currency')
                                                    ->default(true),
                                            ]),
                                    ])
                                    ->columnSpanFull(),
                            ])
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => 
                                isset($state['currency_id']) ? 
                                Currency::find($state['currency_id'])?->name . ' (' . Currency::find($state['currency_id'])?->code . ')' 
                                : 'New Currency Pricing'
                            )
                            ->addActionLabel('Add Currency Pricing')
                            ->minItems(0)
                            ->maxItems(10)
                            ->reorderableWithButtons()
                            ->columnSpanFull(),
                    ]),

                Section::make('Course Options')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                Toggle::make('has_certificate')
                                    ->label('Offers Certificate')
                                    ->default(true),
                                    
                                Toggle::make('has_hostel_option')
                                    ->label('Has Hostel Option')
                                    ->helperText('Set the hostel price in the pricing sections (Basic Hostel Fee)')
                                    ->default(false)
                                    ->live(),

                                TextInput::make('hostel_label')
                                    ->label('Hostel Fee Label')
                                    ->placeholder('e.g. 3 Months Accommodation')
                                    ->visible(fn (Get $get) => (bool) $get('has_hostel_option')),

                                TextInput::make('hostel_note')
                                    ->label('Hostel Note')
                                    ->placeholder('e.g. Accommodation during internship is not included.')
                                    ->visible(fn (Get $get) => (bool) $get('has_hostel_option')),
                                    
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                                    
                                Toggle::make('is_featured')
                                    ->label('Featured Course')
                                    ->default(false),
                            ]),
                    ]),

                Section::make('SEO & Meta Information')
                    ->description('SEO fields can be auto-generated or customized manually')
                    ->collapsed()
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'md' => 12,
                        ])
                            ->schema([
                                TextInput::make('meta_title')
                                    ->label('Meta Title')
                                    ->maxLength(55)
                                    ->helperText('SEO title for search engines (max 55 chars)')
                                    ->columnSpan([
                                        'default' => 1,
                                        'md' => 11,
                                    ]),
                                    
                                Forms\Components\Actions::make([
                                    Action::make('generate_meta_title')
                                        ->icon('heroicon-o-sparkles')
                                        ->color('primary')
                                        ->size('sm')
                                        ->tooltip('Generate meta title')
                                        ->action(function (Get $get, Set $set) {
                                            $title = $get('title');
                                            if ($title) {
                                                $metaTitle = SeoHelperService::generateMetaTitle($title, 55);
                                                $set('meta_title', $metaTitle);
                                            }
                                        }),
                                ])
                                ->columnSpan([
                                    'default' => 1,
                                    'md' => 1,
                                ])
                                ->alignEnd(),
                            ]),
                            
                        Grid::make([
                            'default' => 1,
                            'md' => 12,
                        ])
                            ->schema([
                                Textarea::make('meta_description')
                                    ->label('Meta Description')
                                    ->rows(3)
                                    ->maxLength(145)
                                    ->helperText('SEO description for search engines (max 145 chars)')
                                    ->columnSpan([
                                        'default' => 1,
                                        'md' => 11,
                                    ]),
                                    
                                Forms\Components\Actions::make([
                                    Action::make('generate_meta_desc')
                                        ->icon('heroicon-o-sparkles')
                                        ->color('primary')
                                        ->size('sm')
                                        ->tooltip('Generate meta description')
                                        ->action(function (Get $get, Set $set) {
                                            $title = $get('title');
                                            $description = $get('description');
                                            if ($title) {
                                                $metaDesc = SeoHelperService::generateMetaDescription($title, $description ?? '', 145);
                                                $set('meta_description', $metaDesc);
                                            }
                                        }),
                                ])
                                ->columnSpan([
                                    'default' => 1,
                                    'md' => 1,
                                ])
                                ->alignEnd(),
                            ]),
                            
                        Grid::make([
                            'default' => 1,
                            'md' => 12,
                        ])
                            ->schema([
                                TextInput::make('meta_keywords')
                                    ->label('Meta Keywords')
                                    ->helperText('Comma-separated keywords for SEO')
                                    ->columnSpan([
                                        'default' => 1,
                                        'md' => 11,
                                    ]),
                                    
                                Forms\Components\Actions::make([
                                    Action::make('generate_keywords')
                                        ->icon('heroicon-o-sparkles')
                                        ->color('primary')
                                        ->size('sm')
                                        ->tooltip('Generate meta keywords')
                                        ->action(function (Get $get, Set $set) {
                                            $title = $get('title');
                                            if ($title) {
                                                $keywords = SeoHelperService::generateKeywords($title);
                                                $set('meta_keywords', $keywords);
                                            }
                                        }),
                                ])
                                ->columnSpan([
                                    'default' => 1,
                                    'md' => 1,
                                ])
                                ->alignEnd(),
                            ]),
                            
                        TextInput::make('canonical_url')
                            ->label('Canonical URL')
                            ->url()
                            ->helperText('Leave empty to use default course URL'),
                            
                        Grid::make(2)
                            ->schema([
                                TextInput::make('og_title')
                                    ->label('Open Graph Title')
                                    ->maxLength(60)
                                    ->helperText('For social media sharing'),
                                    
                                FileUpload::make('og_image')
                                    ->label('Open Graph Image')
                                    ->image()
                                    ->directory('og-images')
                                    ->helperText('Recommended: 1200x630px'),
                            ]),
                            
                        Textarea::make('og_description')
                            ->label('Open Graph Description')
                            ->rows(3)
                            ->maxLength(155)
                            ->helperText('For social media sharing'),
                    ]),

                // Hidden field for auto-generated schema markup
                Hidden::make('schema_markup'),
            ]);
    }

    private static function updatePackageCalculations(Get $get, Set $set): void
    {
        // Basic Package Calculations
        $courseFee = floatval($get('course_fee') ?? 0);
        $registrationFee = floatval($get('registration_fee') ?? 0);
        $uniformFee = floatval($get('uniform_fee') ?? 0);
        $discountedPrice = floatval($get('discounted_price') ?? 0);
        
        $effectivePrice = ($discountedPrice > 0 && $discountedPrice < $courseFee) ? $discountedPrice : $courseFee;
        $basicTotal = $effectivePrice + $registrationFee + $uniformFee;
        $basicUpfront = round($basicTotal * 0.7, 2);
        
        $set('basic_package_total', number_format($basicTotal, 2, '.', ''));
        $set('basic_upfront_70', number_format($basicUpfront, 2, '.', ''));

        // Premium Package Calculations
        $premiumFee = floatval($get('premium_package_fee') ?? 0);
        $premiumDiscounted = floatval($get('premium_discounted_price') ?? 0);
        
        $effectivePremium = ($premiumDiscounted > 0 && $premiumDiscounted < $premiumFee) ? $premiumDiscounted : $premiumFee;
        $premiumUpfront = round($effectivePremium * 0.7, 2);
        
        $set('premium_package_total', number_format($effectivePremium, 2, '.', ''));
        $set('premium_upfront_70', number_format($premiumUpfront, 2, '.', ''));
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('Image')
                    ->circular()
                    ->defaultImageUrl(url('/images/default-course.png')),
                    
                TextColumn::make('title')
                    ->label('Course Title')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                    
                TextColumn::make('duration_weeks')
                    ->label('Duration')
                    ->searchable()
                    ->sortable(),
                    
                TextColumn::make('course_fee')
                    ->label('Basic (NGN)')
                    ->money('NGN')
                    ->sortable()
                    ->formatStateUsing(function ($state, $record) {
                        $courseFee = floatval($state ?? 0);
                        $discounted = floatval($record->discounted_price ?? 0);
                        $effective = ($discounted > 0 && $discounted < $courseFee) ? $discounted : $courseFee;
                        $total = $effective + floatval($record->registration_fee ?? 0) + floatval($record->uniform_fee ?? 0);
                        return number_format($total, 0);
                    }),
                    
                TextColumn::make('premium_package_fee')
                    ->label('Premium (NGN)')
                    ->sortable()
                    ->formatStateUsing(fn ($state, $record) => ($record->package_mode ?? 'both') === 'single'
                        ? 'Single fee'
                        : number_format(floatval($state ?? 0), 0)),

                TextColumn::make('coursePrices')
                    ->label('Currencies')
                    ->badge()
                    ->separator(', ')
                    ->formatStateUsing(fn ($state) => $state->currency->code ?? 'N/A')
                    ->color('success')
                    ->limit(3),
                    
                BooleanColumn::make('has_certificate')
                    ->label('Certificate'),
                    
                BooleanColumn::make('is_featured')
                    ->label('Featured'),
                    
                BooleanColumn::make('is_active')
                    ->label('Active'),
                    
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),
                    
                SelectFilter::make('is_featured')
                    ->label('Featured')
                    ->options([
                        1 => 'Featured',
                        0 => 'Regular',
                    ]),
                    
                SelectFilter::make('has_certificate')
                    ->label('Certificate')
                    ->options([
                        1 => 'With Certificate',
                        0 => 'No Certificate',
                    ]),

                SelectFilter::make('currency')
                    ->label('Has Currency Pricing')
                    ->relationship('coursePrices.currency', 'name')
                    ->multiple()
                    ->preload(),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
            'view' => Pages\ViewCourse::route('/{record}'),
        ];
    }
}