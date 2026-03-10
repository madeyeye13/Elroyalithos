<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CourseVideoResource\Pages;
use App\Models\CourseVideo;
use App\Models\CourseModule;
use App\Models\ECourse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Get;

class CourseVideoResource extends Resource
{
    protected static ?string $model = CourseVideo::class;

    protected static ?string $navigationIcon = 'heroicon-o-video-camera';

    protected static ?string $navigationGroup = 'E-Learning';

    protected static ?string $navigationLabel = 'Course Videos';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('course_module_id')
                    ->label('Module')
                    ->options(function () {
                        return CourseModule::with('course')
                            ->get()
                            ->mapWithKeys(function ($module) {
                                return [$module->id => $module->course->title . ' - ' . $module->title];
                            });
                    })
                    ->required()
                    ->searchable(),

                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\Textarea::make('description')
                    ->rows(3),

                // Video Source Selection
                Section::make('Video Source')
                    ->description('Choose how you want to add your video content')
                    ->schema([
                        Forms\Components\Select::make('video_source')
                            ->label('Video Source')
                            ->options([
                                'url' => 'External URL (YouTube, Vimeo, etc.)',
                                'upload' => 'Upload Video File',
                                'embedded' => 'Embedded Code',
                            ])
                            ->default('url')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Forms\Set $set, ?string $state) {
                                // Clear fields when source changes
                                if ($state === 'upload') {
                                    $set('video_url', null);
                                    $set('video_type', 'direct');
                                } elseif ($state === 'url') {
                                    $set('video_file', null);
                                    $set('video_type', 'youtube');
                                } elseif ($state === 'embedded') {
                                    $set('video_file', null);
                                    $set('video_url', null);
                                    $set('video_type', 'embedded');
                                }
                            }),

                        // URL Input (for external videos)
                        Forms\Components\TextInput::make('video_url')
                            ->label('Video URL')
                            ->url()
                            ->helperText('YouTube, Vimeo, or direct video URL')
                            ->visible(fn (Get $get): bool => $get('video_source') === 'url')
                            ->required(fn (Get $get): bool => $get('video_source') === 'url'),

                        // File Upload (for direct video uploads)
                        Forms\Components\FileUpload::make('video_file')
                            ->label('Upload Video')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/ogg', 'video/avi', 'video/mov'])
                            ->directory('videos/uploads')
                            ->visibility('public')
                            ->maxSize(512000) // 500MB max
                            ->helperText('Supported formats: MP4, WebM, OGG, AVI, MOV (Max: 500MB)')
                            ->visible(fn (Get $get): bool => $get('video_source') === 'upload')
                            ->required(fn (Get $get): bool => $get('video_source') === 'upload')
                            ->afterStateUpdated(function (Forms\Set $set, ?string $state) {
                                if ($state) {
                                    // When a file is uploaded, set the video_url to the file path
                                    // and video_type to 'direct'
                                    $set('video_url', $state);
                                    $set('video_type', 'direct');
                                }
                            }),

                        // Embedded Code (for custom embeds)
                        Forms\Components\Textarea::make('embedded_code')
                            ->label('Embedded Code')
                            ->rows(4)
                            ->helperText('Paste your video embed code here')
                            ->visible(fn (Get $get): bool => $get('video_source') === 'embedded')
                            ->required(fn (Get $get): bool => $get('video_source') === 'embedded'),

                        Forms\Components\Select::make('video_type')
                            ->options([
                                'youtube' => 'YouTube',
                                'vimeo' => 'Vimeo',
                                'direct' => 'Direct URL/Upload',
                                'embedded' => 'Embedded Code',
                            ])
                            ->default('youtube')
                            ->required()
                            ->visible(fn (Get $get): bool => $get('video_source') === 'url'),
                    ]),

                Forms\Components\TextInput::make('duration')
                    ->label('Duration (seconds)')
                    ->numeric()
                    ->required()
                    ->helperText('Video duration in seconds'),

                Forms\Components\TextInput::make('order_index')
                    ->label('Order')
                    ->numeric()
                    ->default(0)
                    ->required(),

                Forms\Components\FileUpload::make('thumbnail')
                    ->image()
                    ->directory('videos/thumbnails')
                    ->visibility('public')
                    ->helperText('Optional: Upload a custom thumbnail'),

                Forms\Components\Toggle::make('is_preview')
                    ->label('Preview Video')
                    ->helperText('Can be watched without enrollment'),

                Forms\Components\Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->label('Thumbnail')
                    ->circular(),

                Tables\Columns\TextColumn::make('module.course.title')
                    ->label('Course')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('module.title')
                    ->label('Module')
                    ->searchable()
                    ->sortable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('duration_formatted')
                    ->label('Duration')
                    ->sortable('duration'),

                Tables\Columns\TextColumn::make('video_type')
                    ->label('Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'youtube' => 'danger',
                        'vimeo' => 'info',
                        'direct' => 'success',
                        'embedded' => 'warning',
                        default => 'gray', // fallback for unexpected values like 'mp4'
                    }),

                Tables\Columns\IconColumn::make('is_preview')
                    ->label('Preview')
                    ->boolean(),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean(),

                Tables\Columns\TextColumn::make('order_index')
                    ->label('Order')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('course_module_id')
                    ->label('Module')
                    ->options(function () {
                        return CourseModule::with('course')
                            ->get()
                            ->mapWithKeys(function ($module) {
                                return [$module->id => $module->course->title . ' - ' . $module->title];
                            });
                    }),

                Tables\Filters\SelectFilter::make('video_type')
                    ->options([
                        'youtube' => 'YouTube',
                        'vimeo' => 'Vimeo',
                        'direct' => 'Direct URL/Upload',
                        'embedded' => 'Embedded Code',
                    ]),

                Tables\Filters\TernaryFilter::make('is_preview')
                    ->label('Preview Videos'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListCourseVideos::route('/'),
            'create' => Pages\CreateCourseVideo::route('/create'),
            'edit' => Pages\EditCourseVideo::route('/{record}/edit'),
        ];
    }
}