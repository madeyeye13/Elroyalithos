<?php

// app/Filament/Resources/GeneralCourseResource.php
namespace App\Filament\Resources;

use App\Filament\Resources\GeneralCourseResource\Pages;
use App\Filament\Resources\GeneralCourseResource\RelationManagers;
use App\Models\GeneralCourse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class GeneralCourseResource extends Resource
{
    protected static ?string $model = GeneralCourse::class;
    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationGroup = 'Course Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Course Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        
                        Forms\Components\Textarea::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                        
                        Forms\Components\FileUpload::make('thumbnail')
                            ->image()
                            ->directory('course-thumbnails')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Course Settings')
                    ->schema([
                        Forms\Components\TextInput::make('price')
                            ->numeric()
                            ->prefix('$')
                            ->default(0)
                            ->step(0.01),
                        
                        Forms\Components\TextInput::make('total_duration')
                            ->numeric()
                            ->suffix('minutes')
                            ->default(0)
                            ->helperText('Will be auto-calculated from videos'),
                        
                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->size(60),
                
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('price')
                    ->money()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('total_duration')
                    ->suffix(' min')
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('modules_count')
                    ->counts('modules')
                    ->label('Modules'),
                
                Tables\Columns\TextColumn::make('videos_count')
                    ->counts('videos')
                    ->label('Videos'),
                
                Tables\Columns\TextColumn::make('enrollments_count')
                    ->counts('enrollments')
                    ->label('Enrolled'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\AccessCodesRelationManager::class,
            RelationManagers\ModulesRelationManager::class,
            RelationManagers\VideosRelationManager::class,
            RelationManagers\ResourcesRelationManager::class,
            RelationManagers\EnrollmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGeneralCourses::route('/'),
            'create' => Pages\CreateGeneralCourse::route('/create'),
            'view' => Pages\ViewGeneralCourse::route('/{record}'),
            'edit' => Pages\EditGeneralCourse::route('/{record}/edit'),
        ];
    }
}