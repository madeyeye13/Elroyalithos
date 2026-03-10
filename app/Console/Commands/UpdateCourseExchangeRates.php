<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ECourse;

class UpdateCourseExchangeRates extends Command
{
    protected $signature = 'courses:update-exchange-rates';

    protected $description = 'Update all courses with the latest exchange rates';

    public function handle(): void
    {
        $exchangeRates = ECourse::fetchExchangeRates();

        ECourse::chunk(100, function ($courses) use ($exchangeRates) {
            foreach ($courses as $course) {
                $course->updatePriceConversions($exchangeRates);
            }
        });

        $this->info('Courses updated successfully.');
    }
}
