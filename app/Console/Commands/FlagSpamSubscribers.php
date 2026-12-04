<?php

namespace App\Console\Commands;

use App\Models\NewsletterSubscriber;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * Finds newsletter sign-ups that came from bots and switches them off.
 *
 *   php artisan newsletter:flag-spam              (dry run: only shows what it would do)
 *   php artisan newsletter:flag-spam --apply      (switches the suspected spam off)
 *
 * A sign-up is treated as spam when it was never confirmed AND either:
 *  - its IP address belongs to a data centre / hosting company (bots run on rented servers), or
 *  - the same IP address signed up 3 or more times, or
 *  - the email is obviously fake (e.g. 1@gmail.com).
 * Nothing is deleted: suspected spam is set to inactive and marked with spam_flagged_at.
 */
class FlagSpamSubscribers extends Command
{
    protected $signature = 'newsletter:flag-spam {--since=2026-11-01 : Only check sign-ups from this date} {--apply : Actually switch them off}';

    protected $description = 'Find and switch off newsletter sign-ups made by bots';

    public function handle(): int
    {
        $since = $this->option('since');

        $subscribers = NewsletterSubscriber::where('created_at', '>=', $since)
            ->whereNull('confirmed_at')
            ->whereNull('spam_flagged_at')
            ->orderBy('created_at')
            ->get();

        if ($subscribers->isEmpty()) {
            $this->info('Nothing to check.');
            return self::SUCCESS;
        }

        $ipCounts = $subscribers->groupBy('ip_address')->map->count();
        $lookup = $this->lookupIps($ipCounts->keys()->filter()->values()->all());

        $flagged = collect();
        $kept = collect();

        foreach ($subscribers as $s) {
            $info = $lookup[$s->ip_address] ?? null;
            $reasons = [];

            if ($info && ($info['hosting'] ?? false)) {
                $reasons[] = 'data-centre IP (' . ($info['isp'] ?? '?') . ', ' . ($info['countryCode'] ?? '?') . ')';
            }
            if (($ipCounts[$s->ip_address] ?? 0) >= 3) {
                $reasons[] = 'same IP signed up ' . $ipCounts[$s->ip_address] . ' times';
            }
            if (preg_match('/^[0-9]{1,3}@/', $s->email)) {
                $reasons[] = 'fake-looking email';
            }

            $row = [
                $s->created_at->format('Y-m-d'),
                $s->email,
                $s->ip_address,
                $info ? (($info['countryCode'] ?? '?') . ' / ' . ($info['isp'] ?? '?')) : 'lookup failed',
                $reasons ? implode('; ', $reasons) : '',
            ];

            $reasons ? $flagged->push([$s, $row]) : $kept->push([$s, $row]);
        }

        $this->newLine();
        $this->warn("SUSPECTED SPAM: {$flagged->count()}");
        $this->table(['Date', 'Email', 'IP', 'Country / network', 'Why'], $flagged->pluck(1)->all());

        $this->newLine();
        $this->info("LOOKS REAL (kept, please review): {$kept->count()}");
        $this->table(['Date', 'Email', 'IP', 'Country / network', ''], $kept->pluck(1)->all());

        if (!$this->option('apply')) {
            $this->newLine();
            $this->comment('Dry run only: nothing was changed. Run again with --apply to switch off the suspected spam.');
            return self::SUCCESS;
        }

        $ids = $flagged->map(fn ($pair) => $pair[0]->id)->all();
        NewsletterSubscriber::whereIn('id', $ids)->update([
            'is_active' => false,
            'spam_flagged_at' => now(),
        ]);

        $this->info(count($ids) . ' suspected spam sign-ups switched off (not deleted).');

        return self::SUCCESS;
    }

    /**
     * Looks up IPs with ip-api.com (free, no key; max 100 per request, 15 requests/minute).
     * Returns [ip => ['hosting' => bool, 'countryCode' => 'NG', 'isp' => '...']].
     */
    private function lookupIps(array $ips): array
    {
        $results = [];

        foreach (array_chunk($ips, 100) as $i => $chunk) {
            if ($i > 0) {
                sleep(5); // stay well inside the free rate limit
            }

            try {
                $response = Http::timeout(20)->post(
                    'http://ip-api.com/batch?fields=status,query,countryCode,isp,hosting',
                    $chunk
                );

                foreach ($response->json() ?? [] as $row) {
                    if (($row['status'] ?? '') === 'success') {
                        $results[$row['query']] = $row;
                    }
                }
            } catch (\Throwable $e) {
                $this->warn('IP lookup failed: ' . $e->getMessage() . ' (only the repeat-IP rule will be used)');
            }
        }

        return $results;
    }
}
