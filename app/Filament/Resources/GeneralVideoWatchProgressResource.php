<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GeneralVideoWatchProgressResource\Pages;
use App\Models\GeneralVideoWatchProgress;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GeneralVideoWatchProgressResource extends Resource
{
    protected static ?string $model = GeneralVideoWatchProgress::class;
    protected static ?string $navigationIcon = 'heroicon-o-play-circle';
    protected static ?string $navigationGroup = 'Course Management';
    protected static ?string $navigationLabel = 'Video Progress';
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable(),
                
                Forms\Components\Select::make('course_video_id')
                    ->relationship('video', 'title')
                    ->required()
                    ->searchable(),
                
                Forms\Components\TextInput::make('progress_percentage')
                    ->required()
                    ->numeric()
                    ->suffix('%')
                    ->minValue(0)
                    ->maxValue(100),
                
                Forms\Components\TextInput::make('watch_time')
                    ->required()
                    ->numeric()
                    ->suffix('seconds'),
                
                Forms\Components\Toggle::make('is_completed'),
                
                Forms\Components\DateTimePicker::make('last_watched_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('video.title')
                    ->label('Video')
                    ->searchable()
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('video.course.title')
                    ->label('Course')
                    ->searchable()
                    ->limit(20),
                
                Tables\Columns\TextColumn::make('progress_percentage')
                    ->label('Progress')
                    ->suffix('%')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('watch_time')
                    ->label('Watch Time')
                    ->getStateUsing(fn($record) => gmdate("H:i:s", $record->watch_time))
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_completed')
                    ->boolean()
                    ->label('Completed'),
                
                Tables\Columns\TextColumn::make('last_watched_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_completed'),
                Tables\Filters\SelectFilter::make('course_video_id')
                    ->relationship('video', 'title')
                    ->label('Video'),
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
            ->defaultSort('last_watched_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGeneralVideoWatchProgress::route('/'),
            'create' => Pages\CreateGeneralVideoWatchProgress::route('/create'),
            'edit' => Pages\EditGeneralVideoWatchProgress::route('/{record}/edit'),
        ];
    }
}