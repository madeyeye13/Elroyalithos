<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CoursePrice;
use App\Models\Currency;
use App\Services\ImageOptimizationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * December 2026 course catalogue update for El Royalithos.
 *
 * Run once on the server:
 *   php artisan db:seed --class=CourseCatalogDec2026Seeder --force
 *
 * Safe to run more than once: courses are matched by slug and updated in place.
 * Everything it sets can be edited afterwards in the admin (Courses).
 */
class CourseCatalogDec2026Seeder extends Seeder
{
    /**
     * Naira per 1 unit of each currency. Taken from the prices the site already
     * charges (e.g. ₦650,000 = $425.75), so new prices match existing courses.
     */
    private array $ngnPerUnit = [
        'USD' => 1526.03,
        'GBP' => 2052.15,
        'GHS' => 127.877,
        'XAF' => 2.7174,
        'KES' => 11.834,
    ];

    private const PHOTOS = 'images/course-photos/';

    private array $uniformBasic = ['Institute T-shirt', 'Apron', 'Cap'];
    private array $uniformShort = ['Institute T-shirt', 'Apron', 'Cap', 'Appropriate Footwear'];
    private array $uniformFull = ['Professional Chef Coat', 'Chef Trousers', 'Institute T-shirt', 'Apron', 'Chef Cap', 'Appropriate Footwear'];

    public function run(): void
    {
        // Keep the original pictures before they are replaced; two new courses reuse them for now.
        $oldCakePhoto = Course::where('slug', 'cake-making-and-sugarcraft')->value('image');
        $oldCookingPhoto = Course::where('slug', 'culinary-courses')->value('image');

        // ── Existing 3-month courses: new photo + hostel ─────────────────────
        $this->updateExisting('professional-chef-course', [
            'sort_order' => 1,
            'is_featured' => true,
            'has_hostel_option' => true,
            'hostel_fee' => 250000,
            'hostel_label' => '3 Months Accommodation',
            'hostel_note' => null,
        ], 'professional-culinary-arts.jpg');

        $this->updateExisting('cake-making-and-sugarcraft', [
            'sort_order' => 2,
            'is_featured' => true,
            'has_hostel_option' => true,
            'hostel_fee' => 250000,
            'hostel_label' => '3 Months Accommodation',
            'hostel_note' => null,
        ], 'professional-cake-making-sugarcraft.jpg');

        // ── Turn off "Culinary Courses (Beginner To Advance)" ─────────────────
        Course::where('slug', 'culinary-courses')->update(['is_active' => false, 'is_featured' => false]);

        // ── New courses ───────────────────────────────────────────────────────
        $this->upsertCourse($this->combinationCourse(), 'combination-chef-course.jpg');
        $this->upsertCourse($this->continentalCourse(), 'continental-cuisine.jpg');
        $this->upsertCourse($this->africanCourse(), 'nigerian-cuisine.jpg');
        $this->upsertCourse($this->breadCourse(), 'bread-making-nigerian-pastry.jpg');
        $this->upsertCourse($this->cakeDecoratingCourse(), 'cake-making-and-decorating.jpg');
        $this->upsertCourse($this->sugarcraftCourse(), 'sugarcraft-specialty-cake.jpg');

        // ── Rebuild optimised image sizes for every course (sharper cards) ────
        $service = new ImageOptimizationService();
        foreach (Course::whereNotNull('image')->get() as $course) {
            try {
                $course->optimized_images = $service->optimizeImage($course->image, 'courses');
                $course->saveQuietly();
            } catch (\Throwable $e) {
                Log::warning("Image optimisation skipped for {$course->slug}: {$e->getMessage()}");
                $this->command?->warn("Image optimisation skipped for {$course->slug}: {$e->getMessage()}");
            }
        }

        $this->command?->info('Course catalogue updated.');
    }

    // ─────────────────────────────────────────────────────────────────────────

    private function updateExisting(string $slug, array $fields, ?string $photo): void
    {
        $course = Course::where('slug', $slug)->first();
        if (!$course) {
            $this->command?->warn("Course not found: {$slug}");
            return;
        }

        if ($photo) {
            $fields['image'] = $this->storePhoto($photo, $slug);
        }

        $course->forceFill($fields);
        $course->saveQuietly();

        // Hostel prices in the other currencies
        foreach ($this->currencies() as $code => $currency) {
            CoursePrice::where('course_id', $course->id)
                ->where('currency_id', $currency->id)
                ->update(['hostel_fee' => $this->convert($fields['hostel_fee'] ?? 0, $code)]);
        }

        $this->command?->info("Updated: {$course->title}");
    }

    private function upsertCourse(array $data, ?string $photo, ?string $copyExistingImage = null): void
    {
        $defaults = [
            'package_mode' => 'single',
            'discounted_price' => 0,
            'premium_package_fee' => 0,
            'premium_discounted_price' => 0,
            'premium_hostel_fee' => 0,
            'hostel_fee' => 0,
            'has_certificate' => true,
            'has_hostel_option' => false,
            'is_active' => true,
        ];
        $data = array_merge($defaults, $data);
        $data['og_title'] = $data['og_title'] ?? $data['meta_title'];
        $data['og_description'] = $data['og_description'] ?? $data['meta_description'];

        if ($photo) {
            $data['image'] = $this->storePhoto($photo, $data['slug']);
        } elseif ($copyExistingImage && Storage::disk('public')->exists($copyExistingImage)) {
            $ext = pathinfo($copyExistingImage, PATHINFO_EXTENSION) ?: 'jpg';
            $target = "courses/2026/{$data['slug']}.{$ext}";
            if (!Storage::disk('public')->exists($target)) {
                Storage::disk('public')->copy($copyExistingImage, $target);
            }
            $data['image'] = $target;
        }

        $course = Course::firstOrNew(['slug' => $data['slug']]);
        $isNew = !$course->exists;
        $course->forceFill($data);
        $course->save(); // runs the observer (schema markup) and image optimisation

        foreach ($this->currencies() as $code => $currency) {
            CoursePrice::updateOrCreate(
                ['course_id' => $course->id, 'currency_id' => $currency->id],
                [
                    'course_fee' => $this->convert($data['course_fee'], $code),
                    'registration_fee' => $this->convert($data['registration_fee'] ?? 0, $code),
                    'uniform_fee' => $this->convert($data['uniform_fee'] ?? 0, $code),
                    'discounted_price' => 0,
                    'premium_package_fee' => 0,
                    'premium_discounted_price' => 0,
                    'premium_hostel_fee' => 0,
                    'hostel_fee' => $this->convert($data['hostel_fee'] ?? 0, $code),
                    'is_active' => true,
                ]
            );
        }

        $this->command?->info(($isNew ? 'Created: ' : 'Updated: ') . $course->title);
    }

    private function storePhoto(string $file, string $slug): ?string
    {
        $source = public_path(self::PHOTOS . $file);
        if (!file_exists($source)) {
            $this->command?->warn("Photo missing: {$source}");
            return null;
        }

        // Content-based name: a replaced photo gets a new URL, so browsers don't show the old one.
        $contents = file_get_contents($source);
        $target = "courses/2026/{$slug}-" . substr(md5($contents), 0, 8) . '.jpg';
        if (!Storage::disk('public')->exists($target)) {
            Storage::disk('public')->put($target, $contents);
        }

        return $target;
    }

    private function currencies(): array
    {
        return Currency::whereIn('code', array_keys($this->ngnPerUnit))->get()->keyBy('code')->all();
    }

    private function convert(float $naira, string $code): float
    {
        if ($naira <= 0 || empty($this->ngnPerUnit[$code])) {
            return 0;
        }

        return round($naira / $this->ngnPerUnit[$code]);
    }

    // ── Shared text ──────────────────────────────────────────────────────────

    private function finalProjectNote(): string
    {
        return '<h3>Important Note: Final Project</h3>'
            . '<p>Students are responsible for the cost and provision of all ingredients and materials required for their final project.</p>'
            . '<p>Thank you for your understanding and cooperation.</p>';
    }

    private function practicalProvidedNote(): string
    {
        return '<h3>Practical Training</h3>'
            . '<p>Ingredients and materials for scheduled practical sessions are provided by the Institute.</p>';
    }

    private function studentIngredientsNote(): string
    {
        return '<h3>Important Note on Practical Ingredients</h3>'
            . '<p>Students are responsible for providing and bearing the cost of all ingredients and materials required for their practical training sessions.</p>';
    }

    private function enquiryLine(): string
    {
        return '<p>Explore other <a href="https://elroyalithos.com/academy">courses</a> or <a href="https://elroyalithos.com/contact">contact us</a> to speak with an advisor about enrolling.</p>';
    }

    private function ul(array $items): string
    {
        return '<ul>' . implode('', array_map(fn ($i) => '<li>' . e($i) . '</li>', $items)) . '</ul>';
    }

    // ── Course definitions ───────────────────────────────────────────────────

    private function combinationCourse(): array
    {
        $modules = [
            'Module One: Foundation of Professional Cooking',
            'Module Two: Culinary Arts and Cooking Techniques',
            'Module Three: Pâtisserie and Pastry Production',
            'Module Four: Practical Training and Professional Development',
            'Module Five: Foundations of Baking Science and Core Techniques',
            'Module Six: Cake Fillings, Frostings and Surface Preparation',
            'Module Seven: Sugarcraft, Fondant and Specialty Cake Design',
            'Module Eight: Business Operations and Final Assessment',
        ];

        return [
            'slug' => 'professional-combination-chef-course',
            'title' => 'Professional Combination Chef Course',
            'short_description' => 'A 9-month programme combining Professional Culinary Arts with Professional Cake Making & Sugarcraft, including 3 months of industrial training in a 5-star hotel.',
            'description' => '<p>The Professional Combination Chef Course is a combination of <strong>Professional Culinary Arts</strong> and <strong>Professional Cake Making &amp; Sugarcraft</strong>.</p>'
                . '<h3>Programme Duration: 9 Months (36 Weeks)</h3>'
                . '<ul><li><strong>6 Months:</strong> Intensive Classroom and Practical Training</li><li><strong>3 Months:</strong> Industrial Training in a 5-Star Hotel</li></ul>'
                . '<p>The internship provides students with an opportunity to gain practical industry experience, develop professional skills and apply the knowledge acquired during their training.</p>'
                . '<h3>Training Schedule</h3><p>Training Days: Mondays, Tuesdays and Thursdays.</p>'
                . '<h3>Practical Training</h3><p>All ingredients and materials required for scheduled practical training sessions are provided by the Institute.</p>'
                . $this->enquiryLine(),
            'outline' => '<h3>Course Modules</h3>' . $this->ul($modules),
            'duration_weeks' => '9 Months (36 Weeks)',
            'package_name' => 'Professional Combination Chef Course',
            'package_includes' => $this->uniformFull,
            'course_fee' => 2800000,
            'registration_fee' => 0,
            'uniform_fee' => 0,
            'pricing_notes' => '<h3>The Fee Covers</h3>'
                . $this->ul(['Tuition for the Complete Programme', 'One-Time Registration Fee', 'One Professional Uniform Package'])
                . '<h3>Important Note: Final Project</h3>'
                . '<p>Students are kindly reminded that they are responsible for the cost and provision of all ingredients and materials required for their final project.</p>'
                . '<p>Thank you for your understanding and cooperation.</p>'
                . '<h3>Why Choose El Royalithos Catering Institute Ltd?</h3>'
                . '<p>Our Professional Combination Chef Course provides comprehensive theoretical and practical training in culinary arts, international cuisines, pastry production, professional cake baking, cake decoration and sugarcraft.</p>'
                . '<p>Through six months of intensive training and three months of supervised industry internship, students develop the technical expertise, creativity and professional confidence required to excel in the culinary and baking industries.</p>'
                . '<p>Our goal is to develop versatile, competent and industry-ready professionals equipped with the skills and confidence to build successful careers or establish their own culinary and food businesses.</p>',
            'has_hostel_option' => true,
            'hostel_fee' => 400000,
            'hostel_label' => '6 Months Accommodation',
            'hostel_note' => 'Accommodation during internship is not included.',
            'is_featured' => true,
            'sort_order' => 3,
            'meta_title' => 'Professional Combination Chef Course – Lagos',
            'meta_description' => '9-month chef programme in Lagos: culinary arts, pastry, cake making and sugarcraft, plus 3 months industrial training in a 5-star hotel.',
            'meta_keywords' => 'chef course Lagos, culinary and cake course, professional chef training Nigeria, catering school Lagos, chef internship',
        ];
    }

    private function shortCourse(string $slug, string $title, string $intro, array $content, int $tuition, string $metaTitle, string $metaDescription, int $sort, bool $featured = false): array
    {
        return [
            'slug' => $slug,
            'title' => $title,
            'short_description' => $intro,
            'description' => '<p>' . e($intro) . '</p>'
                . '<h3>Training Information</h3>'
                . '<ul><li><strong>Duration:</strong> 4 Weeks (1 Month)</li><li><strong>Practical Training:</strong> Ingredients and materials for scheduled practical sessions are provided by the Institute</li></ul>'
                . $this->enquiryLine(),
            'outline' => '<h3>Course Content</h3>' . $this->ul($content),
            'duration_weeks' => '4 Weeks (1 Month)',
            'package_name' => $title,
            'package_includes' => $this->uniformShort,
            'course_fee' => $tuition,
            'registration_fee' => 35000,
            'uniform_fee' => 50000,
            'pricing_notes' => $this->practicalProvidedNote() . $this->finalProjectNote(),
            'is_featured' => $featured,
            'sort_order' => $sort,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
        ];
    }

    private function continentalCourse(): array
    {
        return $this->shortCourse(
            'culinary-arts-continental-cuisine',
            'Culinary Arts – Continental Cuisine',
            'A 4-week short course in continental cooking: knife skills, stocks and sauces, meat, poultry and seafood, pasta, salads and professional plating.',
            [
                'Introduction to Continental Cuisine',
                'Knife Skills and Vegetable Cuts',
                'Food Safety, Hygiene and Sanitation',
                'Cooking Methods and Techniques',
                'Stocks, Sauces and Soups',
                'Meat, Poultry and Seafood Preparation',
                'Pasta and Rice Dishes',
                'Continental Salads and Dressings',
                'Breakfast and Main Course Preparation',
                'Food Presentation and Plating',
            ],
            500000,
            'Continental Cuisine Course (4 Weeks) – Lagos',
            '4-week continental cuisine course in Lagos: knife skills, sauces, meat and seafood, pasta, salads and plating. Practical ingredients provided.',
            4,
            true
        );
    }

    private function africanCourse(): array
    {
        return $this->shortCourse(
            'culinary-arts-nigerian-cuisine',
            'Culinary Arts – Nigerian Cuisine',
            'A 4-week short course in Nigerian and West African cooking: traditional soups and stews, rice dishes, snacks and street foods, spices and presentation.',
            [
                'Introduction to African Cuisine',
                'Nigerian and West African Dishes',
                'Traditional Soups and Stews',
                'Rice Dishes and Local Specialities',
                'African Snacks and Street Foods',
                'Traditional Cooking Methods',
                'Spices, Herbs and Seasoning',
                'Food Presentation and Plating',
            ],
            480000,
            'Nigerian Cuisine Course (4 Weeks) – Lagos',
            '4-week Nigerian cuisine course in Lagos: soups and stews, rice dishes, snacks, street food and seasoning. Practical ingredients provided.',
            5
        );
    }

    private function breadCourse(): array
    {
        return $this->shortCourse(
            'bread-making-and-nigerian-pastry',
            'Bread Making and Nigerian Pastry',
            'A 4-week short course in pastry production and bread making: basic ingredients, tools and equipment, shortcrust pastry, bread and classic pastries.',
            [
                'Introduction to Pastry Production',
                'Basic Ingredients',
                'Pastry Tools and Equipment',
                'Shortcrust Pastry',
                'Bread Making',
                'Classic Pastries',
            ],
            450000,
            'Bread Making & Nigerian Pastry Course – Lagos',
            '4-week bread making and Nigerian pastry course in Lagos: shortcrust pastry, bread and classic pastries. Practical ingredients provided.',
            6
        );
    }

    private function cakeCourseBase(string $slug, string $title, string $intro, string $outline, array $uniform, string $metaTitle, string $metaDescription, int $sort): array
    {
        return [
            'slug' => $slug,
            'title' => $title,
            'short_description' => $intro,
            'description' => '<p>' . e($intro) . '</p>'
                . '<h3>Training Information</h3>'
                . '<ul><li><strong>Duration:</strong> 4 Weeks (1 Month)</li><li><strong>Practical Ingredients:</strong> Provided by students (see note below)</li></ul>'
                . $this->enquiryLine(),
            'outline' => $outline,
            'duration_weeks' => '4 Weeks (1 Month)',
            'package_name' => $title,
            'package_includes' => $uniform,
            'course_fee' => 500000,
            'registration_fee' => 35000,
            'uniform_fee' => 50000,
            'pricing_notes' => $this->studentIngredientsNote(),
            'is_featured' => false,
            'sort_order' => $sort,
            'meta_title' => $metaTitle,
            'meta_description' => $metaDescription,
        ];
    }

    private function cakeDecoratingCourse(): array
    {
        $outline = '<h3>Module One: Foundations of Baking Science and Core Techniques</h3>'
            . $this->ul([
                'Understanding Ingredient Functionality and Baking Fundamentals',
                'Kitchen Safety, Hygiene and Sanitation',
                'Science of Baking: Understanding How Flour, Fats, Sugars, Eggs and Leavening Agents Interact During Baking',
                'Baking Terminologies and Techniques: Creaming, Whipping, Mixing and Folding Methods',
                'Baking Different Types of Cakes: Sponge, Butter, Oil-Based, Chiffon and Fruit Cakes',
                'Understanding Baking Temperatures, Timing and Oven Management',
                'Identifying and Troubleshooting Common Baking Faults',
            ])
            . '<h3>Practical Baking Sessions</h3><p>Hands-on preparation of different cake bases, baking techniques and troubleshooting common baking problems.</p>'
            . '<h3>Module Two: Cake Fillings, Frostings and Finishing</h3>'
            . $this->ul([
                'Cake Filling and Layering: Torting and Levelling',
                'Cake Assembly and Structural Stability',
                'Buttercream Preparation and Application',
                'American Buttercream, Crumb Coating and Sharp-Edge Smoothing',
                'Whipped Cream Frosting',
                'Chocolate Ganache Preparation and Application',
                'Ganache Preparation and Application Techniques',
                'Basic Cake Decorating Techniques',
            ])
            . '<h3>Practical Sessions</h3><p>Hands-on production, filling, frosting, decorating and professional finishing of different types of cakes.</p>'
            . '<h3>Module Three: Cake Business Operations</h3>'
            . $this->ul([
                'Cake Costing and Pricing: Ingredients, Overheads, Labour and Profit Margin',
                'Teamwork, Professional Ethics and Workplace Conduct',
                'Final Practical Assessment and Project Presentation',
            ])
            . '<h3>Course Outcomes</h3><p>Upon successful completion, graduates will acquire professional skills in:</p>'
            . $this->ul([
                'Professional Cake Baking',
                'Different Cake Varieties and Baking Techniques',
                'Cake Filling and Layering',
                'Buttercream and Whipped Cream Finishing',
                'Chocolate Ganache Application',
                'Cake Decorating',
                'Cake Costing',
            ]);

        return $this->cakeCourseBase(
            'cake-making-and-decorating',
            'Cake Making and Decorating (Beginner Course)',
            'Learn professional cake baking, fillings, buttercream, whipped cream and ganache finishing, basic decorating and cake costing in this hands-on course.',
            $outline,
            $this->uniformBasic,
            'Beginner Cake Making & Decorating Course – Lagos',
            'Hands-on cake making and decorating course in Lagos: baking science, fillings, buttercream, whipped cream, ganache, decorating and costing.',
            7
        );
    }

    private function sugarcraftCourse(): array
    {
        $outline = '<h3>Module One: Fondant and Sugarcraft Fundamentals</h3>'
            . $this->ul([
                'Introduction to Sugarcraft and Fondant Techniques',
                'Fondant Preparation, Kneading and Colouring',
                'Fondant Application and Covering Techniques',
                'Fondant Paneling, Draping and Texturing',
                'Sugar Flowers and Decorative Sugarcraft',
                'Advanced Cake Decoration Techniques',
                'Creative and Bespoke Cake Design',
            ])
            . '<h3>Module Two: Celebration and Specialty Cake Design</h3>'
            . $this->ul([
                'Birthday Cake Design',
                'Novelty Cake Design',
                'Themed and Bespoke Cake Decoration',
                'Wedding Cake Design and Construction',
                'Multi-Tier Cake Engineering',
                'Internal Dowelling and Tier Stacking',
                'Cake Stability and Structural Support',
            ])
            . '<h3>Module Three: Professional Cake Presentation and Business Operations</h3>'
            . $this->ul([
                'Cake Transportation, Handling and Delivery',
                'Cake Costing and Pricing',
                'Recipe Development',
                'Cake Production Planning',
                'Customer Service and Professional Ethics',
                'Final Practical Assessment and Project Presentation',
            ])
            . '<h3>Practical Sugarcraft and Cake Design Sessions</h3><p>Full-scale production and decoration of celebration, wedding and multi-tiered cakes, incorporating fondant covering, sugar flowers, advanced decoration and professional finishing techniques.</p>'
            . '<h3>Course Outcomes</h3><p>Upon successful completion, graduates will acquire professional competencies in:</p>'
            . $this->ul([
                'Fondant Preparation and Application',
                'Advanced Sugarcraft Techniques',
                'Sugar Flower Making',
                'Bespoke Cake Design',
                'Celebration Cake Decoration',
                'Wedding Cake Design and Construction',
                'Multi-Tier Cake Engineering',
                'Professional Cake Presentation and Packaging',
            ]);

        return $this->cakeCourseBase(
            'sugarcraft-and-specialty-cake-design',
            'Sugarcraft and Specialty Cake Design',
            'Master fondant, sugar flowers, bespoke and celebration cakes, wedding and multi-tier cake engineering, and professional cake presentation.',
            $outline,
            [...$this->uniformBasic, 'Footwear'],
            'Sugarcraft & Specialty Cake Design – Lagos',
            'Sugarcraft and specialty cake course in Lagos: fondant, sugar flowers, celebration, wedding and multi-tier cakes, and cake presentation.',
            8
        );
    }
}
