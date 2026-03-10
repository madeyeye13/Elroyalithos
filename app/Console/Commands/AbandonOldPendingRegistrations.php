<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CourseRegistration;

class AbandonOldPendingRegistrations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:abandon-old-pending-registrations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $updated = CourseRegistration::where('payment_status', 'pending')
            ->where('created_at', '<', now()->subHours(24))
            ->update([
                'payment_status' => 'abandoned',
                'failure_reason' => 'Payment not completed within 24 hours'
            ]);

        $this->info("Marked $updated registrations as abandoned.");
    }
}
