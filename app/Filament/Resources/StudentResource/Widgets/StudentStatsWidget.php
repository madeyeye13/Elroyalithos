<?php

namespace App\Filament\Resources\StudentResource\Widgets;

use App\Models\CourseRegistration;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StudentStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalStudents = CourseRegistration::count();
        
        $admittedStudents = CourseRegistration::where('admission_status', 'admitted')
            ->count();
        
        $pendingAdmissions = CourseRegistration::where('admission_status', 'pending')
            ->count();
        
        $hostelStudents = CourseRegistration::where('include_hostel', true)
            ->where('admission_status', 'admitted')
            ->count();

        return [
            Stat::make('Total Registrations', $totalStudents)
                ->description('All student registrations')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
            
            Stat::make('Admitted Students', $admittedStudents)
                ->description('Successfully admitted')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('success'),
            
            Stat::make('Pending Admissions', $pendingAdmissions)
                ->description('Awaiting admission')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            
            Stat::make('Hostel Students', $hostelStudents)
                ->description('Require accommodation')
                ->descriptionIcon('heroicon-m-home')
                ->color('info'),
        ];
    }
}