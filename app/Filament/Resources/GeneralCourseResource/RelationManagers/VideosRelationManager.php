<?php

namespace App\Filament\Resources\GeneralCourseResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class VideosRelationManager extends RelationManager
{
    protected static string $relationship = 'videos';
    protected static ?string $title = 'Videos';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('general_course_module_id')
                    ->relationship('module', 'title')
                    ->required()
                    ->searchable()
                    ->preload(),
                
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                
                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                
                Forms\Components\Section::make('Video Source')
                    ->description('Choose either upload a video file or provide an external URL')
                    ->schema([
                        Forms\Components\FileUpload::make('video_file')
                            ->label('Upload Video')
                            ->acceptedFileTypes(['video/mp4', 'video/avi', 'video/mov', 'video/wmv'])
                            ->directory('course-videos')
                            ->maxSize(500000) // 500MB
                            ->columnSpanFull(),
                        
                        Forms\Components\TextInput::make('video_url')
                            ->label('External Video URL')
                            ->url()
                            ->placeholder('https://example.com/video.mp4')
                            ->columnSpanFull(),
                    ]),
                
                Forms\Components\TextInput::make('duration')
                    ->required()
                    ->numeric()
                    ->suffix('minutes')
                    ->default(0),
                
                Forms\Components\TextInput::make('order_index')
                    ->required()
                    ->numeric()
                    ->default(0),
                
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('order_index')
                    ->label('Order')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('module.title')
                    ->label('Module')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('duration')
                    ->suffix(' min')
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('video_type')
                    ->getStateUsing(function ($record) {
                        if ($record->video_file) return 'Uploaded';
                        if ($record->video_url) return 'External URL';
                        return 'No Source';
                    })
                    ->colors([
                        'success' => 'Uploaded',
                        'warning' => 'External URL',
                        'danger' => 'No Source',
                    ]),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
                Tables\Filters\SelectFilter::make('general_course_module_id')
                    ->relationship('module', 'title')
                    ->label('Module'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
            ->defaultSort('order_index');
    }
}
