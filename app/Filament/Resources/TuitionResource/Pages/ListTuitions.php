<?php

namespace App\Filament\Resources\TuitionResource\Pages;

use App\Filament\Resources\TuitionResource;
use App\Models\CourseRegistration;
use App\Models\CustomPayment;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions;

class ListTuitions extends ListRecords
{
    protected static string $resource = TuitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('viewExistingStudents')
                ->label('Existing Students')
                ->icon('heroicon-o-academic-cap')
                ->url(route('filament.admin.resources.tuition-payments.existing-students')),
            Actions\Action::make('viewCustomPayments')
                ->label('Custom Payments')
                ->icon('heroicon-o-credit-card')
                ->url(route('filament.admin.resources.tuition-payments.custom-payments')),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All Payments')
                ->badge($this->getAllPaymentsCount()),
            'existing_students' => Tab::make('Existing Students')
                ->badge($this->getExistingStudentsCount()),
            'custom_payments' => Tab::make('Custom Payments')
                ->badge($this->getCustomPaymentsCount()),
        ];
    }

    protected function getAllPaymentsCount(): int
    {
        return CourseRegistration::whereNotNull('paid_amount')
            ->where('paid_amount', '>', 0)
            ->count() + CustomPayment::count();
    }

    protected function getExistingStudentsCount(): int
    {
        return CourseRegistration::whereNotNull('paid_amount')
            ->where('paid_amount', '>', 0)
            ->count();
    }

    protected function getCustomPaymentsCount(): int
    {
        return CustomPayment::count();
    }
}
