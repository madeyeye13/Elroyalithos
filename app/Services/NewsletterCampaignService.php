<?php

namespace App\Services;

use App\Mail\NewsletterEmail;
use App\Models\BlogPost;
use App\Models\NewsletterCampaign;
use App\Models\NewsletterCampaignRecipient;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Newsletter campaigns sent in daily batches.
 *
 * A campaign snapshots the active subscribers when it is created. Every hour the
 * scheduler runs `newsletter:send-batches`; from the campaign's start date and send
 * hour onwards it emails up to `daily_limit` subscribers per day until all are done.
 */
class NewsletterCampaignService
{
    /** Business timezone used for "today" and the send hour. */
    public const TIMEZONE = 'Africa/Lagos';

    /**
     * Emails per run. The scheduler runs every 15 minutes, so 15 per run = up to 60/hour.
     * Keeps us under Hostinger's outgoing rate limit (it refused mail after ~60 in a burst).
     */
    private const MAX_PER_RUN = 15;

    public function create(array $data): NewsletterCampaign
    {
        return DB::transaction(function () use ($data) {
            $campaign = NewsletterCampaign::create([
                'subject' => $data['subject'],
                'content' => $data['content'],
                'blog_post_id' => $data['blog_post_id'] ?? null,
                'daily_limit' => max(1, (int) ($data['daily_limit'] ?? 100)),
                'send_hour' => (int) ($data['send_hour'] ?? 9),
                'starts_on' => $data['starts_on'] ?? now(self::TIMEZONE)->toDateString(),
                'status' => 'scheduled',
            ]);

            $total = 0;
            NewsletterSubscriber::active()->select('id')->orderBy('id')
                ->chunkById(500, function ($subscribers) use ($campaign, &$total) {
                    $now = now();
                    $rows = $subscribers->map(fn ($s) => [
                        'newsletter_campaign_id' => $campaign->id,
                        'newsletter_subscriber_id' => $s->id,
                        'status' => 'pending',
                        'created_at' => $now,
                        'updated_at' => $now,
                    ])->all();
                    NewsletterCampaignRecipient::insert($rows);
                    $total += count($rows);
                });

            $campaign->update(['total_recipients' => $total]);

            if ($total === 0) {
                $campaign->update(['status' => 'completed', 'completed_at' => now()]);
            }

            return $campaign;
        });
    }

    /** Campaign for a blog post: builds a ready-made announcement email. */
    public function createForBlogPost(BlogPost $post, array $options = []): NewsletterCampaign
    {
        return $this->create([
            'subject' => $options['subject'] ?? ('New on our blog: ' . $post->title),
            'content' => $this->blogPostEmailContent($post),
            'blog_post_id' => $post->id,
            'daily_limit' => $options['daily_limit'] ?? 100,
            'send_hour' => $options['send_hour'] ?? 9,
            'starts_on' => $options['starts_on'] ?? null,
        ]);
    }

    public function blogPostEmailContent(BlogPost $post): string
    {
        $url = url('/blog/' . $post->slug);
        $image = $post->featured_image ? asset('storage/' . $post->featured_image) : null;
        $title = e($post->title);
        $excerpt = e($post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 220));

        $html = '<p>We have just published a new article on our blog that we think you will enjoy:</p>';
        if ($image) {
            $html .= '<p><a href="' . $url . '"><img src="' . $image . '" alt="' . $title . '" style="width:100%;max-width:540px;height:auto;border-radius:6px;display:block;"></a></p>';
        }
        $html .= '<h2 style="margin:16px 0 8px;">' . $title . '</h2>';
        $html .= '<p>' . $excerpt . '</p>';
        $html .= '<p style="text-align:center;margin:28px 0;"><a href="' . $url . '" style="background:#a22a72;color:#ffffff;padding:12px 26px;text-decoration:none;font-weight:bold;border-radius:4px;display:inline-block;">Read the full article</a></p>';
        $html .= '<p>Looking to build your skills? <a href="' . url('/academy') . '" style="color:#a22a72;">Explore our courses</a> or <a href="' . url('/consultation') . '" style="color:#a22a72;">book a consultation</a>.</p>';

        return $html;
    }

    /** How many emails this campaign has attempted today (Lagos time). */
    public function attemptedToday(NewsletterCampaign $campaign): int
    {
        $start = now(self::TIMEZONE)->startOfDay()->timezone(config('app.timezone'));

        return $campaign->recipients()
            ->whereIn('status', ['sent', 'failed'])
            ->where('sent_at', '>=', $start)
            ->count();
    }

    /** Send today's next batch for one campaign. Returns number of emails attempted. */
    public function sendBatch(NewsletterCampaign $campaign, bool $ignoreSchedule = false): int
    {
        if ($campaign->status !== 'scheduled') {
            return 0;
        }

        $now = now(self::TIMEZONE);
        if (!$ignoreSchedule) {
            // Compare plain dates (YYYY-MM-DD) so the server timezone can't shift the day
            if (Carbon::parse($campaign->starts_on)->toDateString() > $now->toDateString()) {
                return 0; // not started yet
            }
            if ($now->hour < $campaign->send_hour) {
                return 0; // too early today
            }
        }

        $quota = min($campaign->daily_limit - $this->attemptedToday($campaign), self::MAX_PER_RUN);
        if ($quota <= 0) {
            return 0; // today's batch already sent
        }

        $recipients = $campaign->recipients()
            ->where('status', 'pending')
            ->with('subscriber')
            ->orderBy('id')
            ->limit($quota)
            ->get();

        $attempted = 0;
        foreach ($recipients as $recipient) {
            $subscriber = $recipient->subscriber;

            if (!$subscriber || !$subscriber->is_active) {
                $recipient->update(['status' => 'skipped']);
                continue;
            }

            try {
                Mail::to($subscriber->email)->send(new NewsletterEmail($campaign->subject, $campaign->content, $subscriber));
                $recipient->update(['status' => 'sent', 'sent_at' => now(), 'error' => null]);
            } catch (\Throwable $e) {
                if ($this->isRateLimited($e)) {
                    // The mail server is asking us to slow down: leave this person queued
                    // and stop; the next run (15 minutes later) carries on from here.
                    Log::info("Newsletter campaign {$campaign->id}: mail server rate limit reached, pausing until next run.");
                    break;
                }

                $recipient->update(['status' => 'failed', 'sent_at' => now(), 'error' => mb_substr($e->getMessage(), 0, 500)]);
                Log::warning("Newsletter campaign {$campaign->id}: failed for {$subscriber->email}: {$e->getMessage()}");
            }

            $attempted++;
            sleep(2); // a short pause between emails, gentle on the mail server
        }

        $this->refreshCounts($campaign);

        return $attempted;
    }

    /** Temporary "slow down" replies from the mail server (e.g. Hostinger 451 rate limit). */
    private function isRateLimited(\Throwable $e): bool
    {
        $message = strtolower($e->getMessage());

        return str_contains($message, 'ratelimit')
            || str_contains($message, 'rate limit')
            || str_contains($message, '"451"') || str_contains($message, ' 451 ')
            || str_contains($message, 'too many');
    }

    public function refreshCounts(NewsletterCampaign $campaign): void
    {
        $counts = $campaign->recipients()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $pending = (int) ($counts['pending'] ?? 0);

        $campaign->forceFill([
            'sent_count' => (int) ($counts['sent'] ?? 0),
            'failed_count' => (int) ($counts['failed'] ?? 0),
            'last_sent_at' => now(),
        ]);

        if ($pending === 0 && $campaign->status === 'scheduled') {
            $campaign->status = 'completed';
            $campaign->completed_at = now();
        }

        $campaign->save();
    }

    /** Put failed recipients back in the queue so they are retried in the next batch. */
    public function retryFailed(NewsletterCampaign $campaign): int
    {
        $count = $campaign->recipients()->where('status', 'failed')->update(['status' => 'pending', 'error' => null]);

        if ($count > 0 && $campaign->status === 'completed') {
            $campaign->update(['status' => 'scheduled', 'completed_at' => null]);
        }
        $this->refreshCounts($campaign);

        return $count;
    }
}
