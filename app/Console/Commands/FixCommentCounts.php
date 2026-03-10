<?php

namespace App\Console\Commands;

use App\Models\BlogPost;
use Illuminate\Console\Command;

class FixCommentCounts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blog:fix-comment-counts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix comment counts for all blog posts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to fix comment counts...');
        
        $totalPosts = BlogPost::count();
        $updatedPosts = 0;
        
        $progressBar = $this->output->createProgressBar($totalPosts);
        $progressBar->start();

        BlogPost::chunk(100, function ($posts) use (&$updatedPosts, $progressBar) {
            foreach ($posts as $post) {
                $approvedCommentsCount = $post->comments()
                    ->where('status', 'approved')
                    ->count();
                
                // Only update if the count is different
                if ($post->comments_count != $approvedCommentsCount) {
                    $post->update(['comments_count' => $approvedCommentsCount]);
                    $updatedPosts++;
                }
                
                $progressBar->advance();
            }
        });

        $progressBar->finish();
        $this->newLine();
        
        $this->info("Comment counts updated successfully!");
        $this->info("Total posts processed: {$totalPosts}");
        $this->info("Posts updated: {$updatedPosts}");
        
        return 0;
    }
}