<?php

namespace App\Filament\Resources\GeneralCourseResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class ResourcesRelationManager extends RelationManager
{
    protected static string $relationship = 'resources';
    protected static ?string $title = 'Resources';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('general_course_module_id')
                    ->relationship('module', 'title')
                    ->nullable()
                    ->searchable()
                    ->preload()
                    ->helperText('Leave empty for course-level resources'),
                
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                
                Forms\Components\Textarea::make('description')
                    ->maxLength(65535)
                    ->columnSpanFull(),
                
                Forms\Components\FileUpload::make('file_path')
                    ->label('PDF File')
                    ->required()
                    ->acceptedFileTypes(['application/pdf'])
                    ->directory('course-resources')
                    ->storeFileNamesIn('file_name')
                    ->columnSpanFull(),
                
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
                    ->sortable()
                    ->placeholder('Course Level'),
                
                Tables\Columns\TextColumn::make('file_name')
                    ->label('File')
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('file_size_formatted')
                    ->label('Size'),
                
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
                Tables\Actions\Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn($record) => Storage::url($record->file_path))
                    ->openUrlInNewTab(),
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

