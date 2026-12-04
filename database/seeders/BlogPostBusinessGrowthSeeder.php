<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Publishes the blog post "Building a Business That Can Stand the Test of Time".
 *
 *   php artisan db:seed --class=BlogPostBusinessGrowthSeeder --force
 *
 * If the post already exists it is left alone (so edits made in the admin are kept).
 */
class BlogPostBusinessGrowthSeeder extends Seeder
{
    private const SLUG = 'building-a-business-that-can-stand-the-test-of-time';

    public function run(): void
    {
        if (BlogPost::where('slug', self::SLUG)->exists()) {
            $this->command?->warn('Post already exists, nothing changed. Edit it in the admin (Blog Posts).');
            return;
        }

        $content = file_get_contents(database_path('seeders/content/' . self::SLUG . '.html'));

        // The web root (public_html) is separate from Laravel's public/ folder, so pictures
        // must live in storage. Copy each inline picture there and point the post at it.
        $content = preg_replace_callback('#src="/images/course-photos/([^"]+)"#', function ($m) {
            $source = public_path('images/course-photos/' . $m[1]);
            $target = 'blog/content/' . $m[1];
            if (file_exists($source) && !Storage::disk('public')->exists($target)) {
                Storage::disk('public')->put($target, file_get_contents($source));
            }

            return 'src="/storage/' . $target . '"';
        }, $content);

        // Featured image: copy the photo into storage like an admin upload
        $featured = null;
        $source = public_path('images/course-photos/cake-making-and-decorating.jpg');
        if (file_exists($source)) {
            $featured = 'blog/featured/' . self::SLUG . '.jpg';
            Storage::disk('public')->put($featured, file_get_contents($source));
        }

        $category = BlogCategory::firstOrCreate(
            ['slug' => 'food-business'],
            ['name' => 'Food Business', 'description' => 'Practical advice for running and growing a catering, bakery or food business.', 'is_active' => true]
        );

        $author = User::where('is_admin', true)->orderBy('id')->first();

        $title = 'Building a Business That Can Stand the Test of Time';
        $metaDescription = 'Practical lessons on quality, cash flow, people, branding and systems to help your catering or bakery business in Nigeria grow and last.';
        $wordCount = str_word_count(strip_tags($content));

        BlogPost::create([
            'title' => $title,
            'slug' => self::SLUG,
            'excerpt' => 'The secrets of business growth, professionalism, customer loyalty and long-term success: eight principles every food entrepreneur should understand, plus a checklist to review your own business.',
            'content' => $content,
            'featured_image' => $featured,
            'author_id' => $author?->id,
            'author_name' => 'El Royalithos',
            'author_bio' => 'El Royalithos Catering Institute Ltd trains professional chefs, pastry chefs, cake designers and food entrepreneurs in Lagos.',
            'category_id' => $category->id,
            'tags' => ['business growth', 'food business', 'catering business', 'bakery business', 'entrepreneurship', 'small business Nigeria'],
            'meta_title' => 'How to Build a Food Business That Lasts | El Royalithos',
            'meta_description' => $metaDescription,
            'meta_keywords' => ['food business Nigeria', 'catering business tips', 'bakery business growth', 'small business cash flow', 'business growth checklist'],
            'og_title' => $title,
            'og_description' => $metaDescription,
            'og_image' => $featured,
            'og_type' => 'article',
            'twitter_card_type' => 'summary_large_image',
            'twitter_title' => $title,
            'twitter_description' => $metaDescription,
            'twitter_image' => $featured,
            'canonical_url' => url('/blog/' . self::SLUG),
            'word_count' => $wordCount,
            'reading_time' => max(1, (int) ceil($wordCount / 200)),
            'status' => 'published',
            'published_at' => now(),
            'is_featured' => true,
            'allows_comments' => true,
            'is_evergreen' => true,
        ]);

        $this->command?->info("Published: {$title}");
        $this->command?->info(url('/blog/' . self::SLUG));
    }
}
