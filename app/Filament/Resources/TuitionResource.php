<?php
// app/Filament/Resources/TuitionResource.php

namespace App\Filament\Resources;

use App\Filament\Resources\TuitionResource\Pages;
use App\Models\CourseRegistration;
use App\Models\CustomPayment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Carbon\Carbon;

class TuitionResource extends Resource
{
    // Set CourseRegistration as the primary model
    protected static ?string $model = CourseRegistration::class;
    
    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    protected static ?string $navigationLabel = 'Tuition Payments';
    protected static ?string $slug = 'tuition-payments';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // This will be customized per page
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // This will be customized per page
            ])
            ->filters([
                // This will be customized per page
            ])
            ->actions([
                // This will be customized per page
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTuitions::route('/'),
            'existing-students' => Pages\ListExistingStudentPayments::route('/existing-students'),
            'custom-payments' => Pages\ListCustomPayments::route('/custom-payments'),
            'view-existing-student' => Pages\ViewExistingStudentPayment::route('/existing-students/{record}'),
            'view-custom-payment' => Pages\ViewCustomPayment::route('/custom-payments/{record}'),
        ];
    }
}