<?php

namespace App\Filament\Resources\GeneralCourseResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class AccessCodesRelationManager extends RelationManager
{
    protected static string $relationship = 'accessCodes';
    protected static ?string $title = 'Access Codes';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->maxLength(255)
                    ->default(fn() => strtoupper(Str::random(8)))
                    ->unique(ignoreRecord: true),
                
                Forms\Components\TextInput::make('max_uses')
                    ->required()
                    ->numeric()
                    ->default(20)
                    ->minValue(1),
                
                Forms\Components\DateTimePicker::make('expires_at')
                    ->nullable(),
                
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('code')
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('current_uses')
                    ->label('Used'),
                
                Tables\Columns\TextColumn::make('max_uses')
                    ->label('Max Uses'),
                
                Tables\Columns\TextColumn::make('usage_percentage')
                    ->label('Usage %')
                    ->getStateUsing(fn($record) => round(($record->current_uses / $record->max_uses) * 100, 1) . '%'),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
                
                Tables\Columns\TextColumn::make('expires_at')
                    ->dateTime()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active'),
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
            ]);
    }
}