<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Grid;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Actions\Action;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Blog Posts';
    protected static ?string $navigationGroup = 'Blog Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Blog Post')
                    ->tabs([
                        // Main Content Tab
                        Tabs\Tab::make('Content')
                            ->schema([
                                Section::make('Basic Information')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('title')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                                        if (!$get('slug') || $get('slug') === Str::slug($get('title'))) {
                                                            $set('slug', Str::slug($state));
                                                        }
                                                        
                                                        // Auto-generate SEO fields
                                                        static::generateSeoFields($get, $set, $state);
                                                    }),
                                                
                                                Forms\Components\TextInput::make('slug')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->unique(BlogPost::class, 'slug', ignoreRecord: true)
                                                    ->rules(['alpha_dash']),
                                            ]),

                                        Forms\Components\Textarea::make('excerpt')
                                            ->required()
                                            ->maxLength(500)
                                            ->rows(3)
                                            ->hint('Brief summary of the post (will be used for meta description if not set)')
                                            ->live(onBlur: true)
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                                if (!$get('meta_description')) {
                                                    $set('meta_description', Str::limit($state, 160));
                                                }
                                            }),

                                        Forms\Components\RichEditor::make('content')
                                            ->required()
                                            ->columnSpanFull()
                                            ->live(debounce: 1000)
                                            ->toolbarButtons([
                                                'attachFiles',
                                                'blockquote',
                                                'bold',
                                                'bulletList',
                                                'codeBlock',
                                                'h2',
                                                'h3',
                                                'italic',
                                                'link',
                                                'orderedList',
                                                'redo',
                                                'strike',
                                                'underline',
                                                'undo',
                                            ])
                                            ->fileAttachmentsDisk('public')
                                            ->fileAttachmentsDirectory('blog/attachments')
                                            ->fileAttachmentsVisibility('public')
                                            ->extraInputAttributes([
                                                'data-tinyconfig' => json_encode([
                                                    'plugins' => 'advlist autolink lists link image charmap print preview anchor searchreplace visualblocks code fullscreen insertdatetime media table paste code help wordcount',
                                                    'toolbar' => 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist | outdent indent | removeformat | help',
                                                    'image_advtab' => true,
                                                    'image_caption' => true,
                                                    'image_title' => true,
                                                    'file_picker_types' => 'image',
                                                    'file_picker_callback' => 'function(cb, value, meta) {
                                                        var input = document.createElement("input");
                                                        input.setAttribute("type", "file");
                                                        input.setAttribute("accept", "image/*");
                                                        input.onchange = function(){
                                                            var file = this.files[0];
                                                            var reader = new FileReader();
                                                            reader.onload = function () {
                                                                var id = "blobid" + (new Date()).getTime();
                                                                var blobCache =  tinymce.activeEditor.editorUpload.blobCache;
                                                                var base64 = reader.result.split(",")[1];
                                                                var blobInfo = blobCache.create(id, file, base64);
                                                                blobCache.add(blobInfo);
                                                                cb(blobInfo.blobUri(), { title: file.name });
                                                            };
                                                            reader.readAsDataURL(file);
                                                        };
                                                        input.click();
                                                    }',
                                                    'images_upload_handler' => 'function (blobInfo, success, failure) {
                                                        // Handle image upload and return clean img tag
                                                        var formData = new FormData();
                                                        formData.append("file", blobInfo.blob(), blobInfo.filename());
                                                        
                                                        // You would need to implement the upload endpoint
                                                        fetch("/admin/upload-image", {
                                                            method: "POST",
                                                            body: formData,
                                                            headers: {
                                                                "X-CSRF-TOKEN": document.querySelector("meta[name=csrf-token]").getAttribute("content")
                                                            }
                                                        }).then(response => response.json())
                                                        .then(result => {
                                                            success(result.location);
                                                        }).catch(error => {
                                                            failure("Upload failed");
                                                        });
                                                    }',
                                                ])
                                            ])
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                                $wordCount = str_word_count(strip_tags($state));
                                                $set('word_count', $wordCount);
                                                $set('reading_time', max(1, ceil($wordCount / 200)));
                                            }),
                                    ]),

                                Section::make('Media')
                                    ->schema([
                                        Forms\Components\FileUpload::make('featured_image')
                                            ->image()
                                            ->disk('public')
                                            ->directory('blog/featured')
                                            ->visibility('public')
                                            ->imageEditor()
                                            ->imageEditorAspectRatios(['16:9', '4:3', '1:1']),

                                        Forms\Components\FileUpload::make('gallery_images')
                                            ->image()
                                            ->multiple()
                                            ->disk('public')
                                            ->directory('blog/gallery')
                                            ->visibility('public')
                                            ->reorderable(),
                                    ])->columns(2),

                                Section::make('Categorization')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                Forms\Components\Select::make('category_id')
                                                    ->label('Category')
                                                    ->required()
                                                    ->relationship('category', 'name')
                                                    ->searchable()
                                                    ->preload()
                                                    ->createOptionForm([
                                                        Forms\Components\TextInput::make('name')
                                                            ->required()
                                                            ->maxLength(255),
                                                        Forms\Components\TextInput::make('slug')
                                                            ->maxLength(255),
                                                        Forms\Components\Textarea::make('description'),
                                                        Forms\Components\ColorPicker::make('color')
                                                            ->default('#8B5CF6'),
                                                    ]),

                                                Forms\Components\TagsInput::make('tags')
                                                    ->separator(',')
                                                    ->placeholder('Add tags...')
                                                    ->hint('Press enter to add a tag'),
                                            ]),
                                    ]),
                            ]),

                        // Author Tab
                        Tabs\Tab::make('Author')
                            ->schema([
                                Section::make('Author Information')
                                    ->schema([
                                        Forms\Components\Select::make('author_id')
                                            ->label('Author')
                                            ->required()
                                            ->relationship('author', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->live()
                                            ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                                if ($state) {
                                                    $user = User::find($state);
                                                    if ($user) {
                                                        $set('author_name', $user->name);
                                                        $set('author_avatar', $user->avatar);
                                                        $set('author_bio', $user->bio);
                                                    }
                                                }
                                            }),

                                        Forms\Components\TextInput::make('author_name')
                                            ->required()
                                            ->maxLength(255)
                                            ->disabled()
                                            ->dehydrated(true),

                                        Forms\Components\FileUpload::make('author_avatar')
                                            ->image()
                                            ->disk('public')
                                            ->directory('authors')
                                            ->visibility('public')
                                            ->disabled()
                                            ->dehydrated(true),

                                        Forms\Components\Textarea::make('author_bio')
                                            ->maxLength(1000)
                                            ->rows(3)
                                            ->disabled()
                                            ->dehydrated(true),
                                    ]),
                            ]),

                        // SEO Tab
                        Tabs\Tab::make('SEO')
                            ->schema([
                                Section::make('Meta Tags')
                                    ->description('These fields are auto-generated but can be customized')
                                    ->schema([
                                        Forms\Components\TextInput::make('meta_title')
                                            ->maxLength(60)
                                            ->hint('Recommended: 50-60 characters')
                                            ->suffixAction(
                                                Forms\Components\Actions\Action::make('generate_meta_title')
                                                    ->icon('heroicon-m-sparkles')
                                                    ->action(function (Get $get, Set $set) {
                                                        $title = $get('title');
                                                        if ($title) {
                                                            $optimizedTitle = static::generateOptimizedTitle($title);
                                                            $set('meta_title', Str::limit($optimizedTitle, 60));
                                                        }
                                                    })
                                            ),

                                        Textarea::make('meta_description')
                                        ->maxLength(160)
                                        ->rows(3)
                                        ->hint('Recommended: 150-160 characters')
                                        ->hintAction(
                                            Action::make('generate_meta_description')
                                                ->icon('heroicon-m-sparkles')
                                                ->label('Generate')
                                                ->action(function (Get $get, Set $set) {
                                                    $excerpt = $get('excerpt');
                                                    $title = $get('title');

                                                    if ($excerpt || $title) {
                                                        $optimizedDesc = static::generateOptimizedDescription($title, $excerpt);
                                                        $set('meta_description', Str::limit($optimizedDesc, 160));
                                                    }
                                                })
                                            ),

                                        Forms\Components\TagsInput::make('meta_keywords')
                                            ->separator(',')
                                            ->placeholder('Add keywords...')
                                            ->hint('Long-tail, low competition keywords')
                                            ->suffixAction(
                                                Forms\Components\Actions\Action::make('generate_keywords')
                                                    ->icon('heroicon-m-sparkles')
                                                    ->action(function (Get $get, Set $set) {
                                                        $title = $get('title');
                                                        $content = strip_tags($get('content') ?? '');
                                                        $category = $get('category_id');
                                                        
                                                        if ($title) {
                                                            $keywords = static::generateLongTailKeywords($title, $content, $category);
                                                            $set('meta_keywords', $keywords);
                                                        }
                                                    })
                                            ),

                                        Forms\Components\TextInput::make('canonical_url')
                                            ->url()
                                            ->placeholder('Leave empty for auto-generation'),
                                    ]),

                                Section::make('Social Media')
                                    ->schema([
                                        Grid::make(2)
                                            ->schema([
                                                // Open Graph
                                                Forms\Components\Fieldset::make('Open Graph')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('og_title')
                                                            ->maxLength(95)
                                                            ->placeholder('Auto-generated from title'),

                                                        Forms\Components\Textarea::make('og_description')
                                                            ->maxLength(297)
                                                            ->rows(2)
                                                            ->placeholder('Auto-generated from excerpt'),

                                                        Forms\Components\FileUpload::make('og_image')
                                                            ->image()
                                                            ->disk('public')
                                                            ->directory('blog/og-images')
                                                            ->visibility('public')
                                                            ->hint('Recommended: 1200x630px'),

                                                        Forms\Components\Select::make('og_type')
                                                            ->options([
                                                                'article' => 'Article',
                                                                'blog' => 'Blog',
                                                                'website' => 'Website',
                                                            ])
                                                            ->default('article'),
                                                    ]),

                                                // Twitter Card
                                                Forms\Components\Fieldset::make('Twitter Card')
                                                    ->schema([
                                                        Forms\Components\Select::make('twitter_card_type')
                                                            ->options([
                                                                'summary' => 'Summary',
                                                                'summary_large_image' => 'Summary Large Image',
                                                            ])
                                                            ->default('summary_large_image'),

                                                        Forms\Components\TextInput::make('twitter_title')
                                                            ->maxLength(70)
                                                            ->placeholder('Auto-generated from title'),

                                                        Forms\Components\Textarea::make('twitter_description')
                                                            ->maxLength(200)
                                                            ->rows(2)
                                                            ->placeholder('Auto-generated from excerpt'),

                                                        Forms\Components\FileUpload::make('twitter_image')
                                                            ->image()
                                                            ->disk('public')
                                                            ->directory('blog/twitter-images')
                                                            ->visibility('public')
                                                            ->hint('Recommended: 1200x675px'),
                                                    ]),
                                            ]),
                                    ]),
                            ]),

                        // Publishing Tab
                        Tabs\Tab::make('Publishing')
                        ->schema([
                            Section::make('Publishing Options')
                                ->schema([
                                    Grid::make(2)
                                        ->schema([
                                            Forms\Components\Select::make('status')
                                                ->required()
                                                ->options([
                                                    'draft' => 'Draft',
                                                    'published' => 'Published',
                                                    'scheduled' => 'Scheduled',
                                                    'archived' => 'Archived',
                                                ])
                                                ->default('draft')
                                                ->live()
                                                ->afterStateUpdated(function (Get $get, Set $set, ?string $state) {
                                                    // Auto-set published_at when status changes to published
                                                    if ($state === 'published' && !$get('published_at')) {
                                                        $set('published_at', now());
                                                    }
                                                }),

                                            Forms\Components\DateTimePicker::make('published_at')
                                                ->default(fn (Get $get) => $get('status') === 'published' ? now() : null)
                                                ->hidden(fn (Get $get) => $get('status') !== 'published')
                                                ->required(fn (Get $get) => $get('status') === 'published'),

                                            Forms\Components\DateTimePicker::make('scheduled_at')
                                                ->hidden(fn (Get $get) => $get('status') !== 'scheduled')
                                                ->required(fn (Get $get) => $get('status') === 'scheduled'),
                                        ]),

                                    Grid::make(3)
                                        ->schema([
                                            Forms\Components\Toggle::make('is_featured')
                                                ->label('Featured Post'),

                                            Forms\Components\Toggle::make('allows_comments')
                                                ->label('Allow Comments')
                                                ->default(true),

                                            Forms\Components\Toggle::make('is_evergreen')
                                                ->label('Evergreen Content')
                                                ->hint('Timeless content that remains relevant'),
                                        ]),
                                ]),


                                Section::make('Content Analysis')
                                    ->schema([
                                        Grid::make(3)
                                            ->schema([
                                                Forms\Components\TextInput::make('reading_time')
                                                    ->label('Reading Time (minutes)')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->dehydrated(true)
                                                    ->suffix('min'),

                                                Forms\Components\TextInput::make('word_count')
                                                    ->label('Word Count')
                                                    ->numeric()
                                                    ->disabled()
                                                    ->dehydrated(true)
                                                    ->suffix('words'),

                                                Forms\Components\TextInput::make('readability_score')
                                                    ->label('Readability Score')
                                                    ->numeric()
                                                    ->step(0.01)
                                                    ->hint('Flesch Reading Ease Score'),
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
                Tables\Columns\ImageColumn::make('featured_image')
                    ->size(60)
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > 50 ? $state : null;
                    }),

                Tables\Columns\TextColumn::make('category.name')
                    ->badge()
                    ->color(fn (BlogPost $record): string => $record->category->color ?? 'gray')
                    ->sortable(),

                Tables\Columns\TextColumn::make('author_name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'secondary' => 'draft',
                        'success' => 'published',
                        'warning' => 'scheduled',
                        'danger' => 'archived',
                    ]),

                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),

                Tables\Columns\TextColumn::make('views_count')
                    ->label('Views')
                    ->numeric()
                    ->sortable(),

                Tables\Columns\TextColumn::make('reading_time')
                    ->label('Read Time')
                    ->suffix(' min')
                    ->sortable(),

                Tables\Columns\TextColumn::make('published_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'scheduled' => 'Scheduled',
                        'archived' => 'Archived',
                    ]),

                SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->preload(),

                Filter::make('is_featured')
                    ->query(fn (Builder $query): Builder => $query->where('is_featured', true))
                    ->label('Featured Posts'),

                Filter::make('published_this_week')
                    ->query(fn (Builder $query): Builder => $query->where('published_at', '>=', now()->startOfWeek()))
                    ->label('Published This Week'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('view')
                    ->url(fn (BlogPost $record): string => "/blog/{$record->slug}")
                    ->openUrlInNewTab()
                    ->icon('heroicon-m-eye'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\BulkAction::make('publish')
                        ->action(fn (Collection $records) => $records->each->update(['status' => 'published', 'published_at' => now()]))
                        ->requiresConfirmation()
                        ->icon('heroicon-m-check'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListBlogPosts::route('/'),
            'create' => Pages\CreateBlogPost::route('/create'),
            'edit' => Pages\EditBlogPost::route('/{record}/edit'),
        ];
    }

    // Helper methods for SEO generation
    protected static function generateSeoFields(Get $get, Set $set, ?string $title): void
    {
        if (!$title) return;

        // Generate meta title if not set
        if (!$get('meta_title')) {
            $optimizedTitle = static::generateOptimizedTitle($title);
            $set('meta_title', Str::limit($optimizedTitle, 60));
        }

        // Generate keywords if not set
        if (empty($get('meta_keywords'))) {
            $keywords = static::generateLongTailKeywords($title, '', null);
            $set('meta_keywords', $keywords);
        }
    }

    protected static function generateOptimizedTitle(string $title): string
    {
        // Add power words and make it more compelling
        $powerWords = ['Ultimate', 'Complete', 'Essential', 'Proven', 'Expert', 'Simple', 'Quick'];
        $randomPowerWord = $powerWords[array_rand($powerWords)];
        
        // Check if title already contains a power word
        foreach ($powerWords as $word) {
            if (stripos($title, $word) !== false) {
                return $title;
            }
        }
        
        return $randomPowerWord . ' Guide to ' . $title;
    }

    protected static function generateOptimizedDescription(string $title, ?string $excerpt): string
    {
        if ($excerpt) {
            return "Discover " . lcfirst($excerpt) . " Get expert insights and actionable tips.";
        }
        
        return "Learn everything about " . lcfirst($title) . ". Expert insights, practical tips, and proven strategies.";
    }

    protected static function generateLongTailKeywords(string $title, string $content = '', ?int $categoryId = null): array
    {
        $baseKeywords = [];
        
        // Extract main keywords from title
        $titleWords = explode(' ', strtolower($title));
        $titleWords = array_filter($titleWords, function($word) {
            return strlen($word) > 3 && !in_array($word, ['the', 'and', 'or', 'but', 'for', 'with', 'how', 'what', 'when', 'where', 'why']);
        });

        // Generate long-tail variations
        $longTailPrefixes = [
            'how to',
            'best practices for',
            'complete guide to',
            'tips for',
            'beginner guide to',
            'advanced techniques for',
            'step by step',
            'ultimate guide to'
        ];

        $longTailSuffixes = [
            'for beginners',
            'step by step',
            'best practices',
            'complete guide',
            'tips and tricks',
            'ultimate guide',
            'expert advice',
            'proven methods'
        ];

        // Create combinations
        foreach ($titleWords as $word) {
            $baseKeywords[] = $word;
            
            // Add some long-tail variations
            if (count($baseKeywords) < 8) {
                $baseKeywords[] = $longTailPrefixes[array_rand($longTailPrefixes)] . ' ' . $word;
                $baseKeywords[] = $word . ' ' . $longTailSuffixes[array_rand($longTailSuffixes)];
            }
        }

        // Add category-specific keywords if available
        if ($categoryId) {
            $category = BlogCategory::find($categoryId);
            if ($category) {
                $baseKeywords[] = strtolower($category->name) . ' guide';
                $baseKeywords[] = 'best ' . strtolower($category->name) . ' tips';
            }
        }

        return array_slice(array_unique($baseKeywords), 0, 10);
    }
}