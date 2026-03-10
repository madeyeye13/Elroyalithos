<?php

namespace App\Filament\Resources\PaymentResource\Widgets;

use App\Models\CourseRegistration;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PaymentStatsWidget extends BaseWidget
{
    protected function getStats(): array
    {
        $totalRevenue = CourseRegistration::where('payment_status', 'paid')
            ->sum('paid_amount');
        
        $pendingPayments = CourseRegistration::where('payment_status', 'pending')
            ->count();
        
        $completedPayments = CourseRegistration::where('payment_status', 'paid')
            ->count();
        
        $outstandingBalance = CourseRegistration::where('balance_amount', '>', 0)
            ->sum('balance_amount');

        return [
            Stat::make('Total Revenue', '₦' . number_format($totalRevenue, 0))
                ->description('From completed payments')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
            
            Stat::make('Pending Payments', $pendingPayments)
                ->description('Awaiting payment')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            
            Stat::make('Completed Payments', $completedPayments)
                ->description('Successfully paid')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),
            
            Stat::make('Outstanding Balance', '₦' . number_format($outstandingBalance, 0))
                ->description('From upfront payments')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}