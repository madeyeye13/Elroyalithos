<?php

namespace App\Console\Commands;

use App\Models\NewsletterCampaign;
use App\Services\NewsletterCampaignService;
use Illuminate\Console\Command;

class SendNewsletterBatches extends Command
{
    protected $signature = 'newsletter:send-batches {--campaign= : Only this campaign ID} {--now : Ignore start date and send hour (for testing)}';

    protected $description = "Send today's batch for every scheduled newsletter campaign (runs hourly)";

    public function handle(NewsletterCampaignService $service): int
    {
        $query = NewsletterCampaign::where('status', 'scheduled');
        if ($this->option('campaign')) {
            $query->whereKey($this->option('campaign'));
        }

        $campaigns = $query->get();
        if ($campaigns->isEmpty()) {
            $this->info('No scheduled campaigns.');
            return self::SUCCESS;
        }

        foreach ($campaigns as $campaign) {
            $attempted = $service->sendBatch($campaign, (bool) $this->option('now'));
            $campaign->refresh();
            $this->line("#{$campaign->id} \"{$campaign->subject}\": {$attempted} sent this run; {$campaign->sent_count}/{$campaign->total_recipients} delivered, {$campaign->failed_count} failed, status {$campaign->status}");
        }

        return self::SUCCESS;
    }
}
