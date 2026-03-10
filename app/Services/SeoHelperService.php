<?php

namespace App\Services;

use Illuminate\Support\Str;

class SeoHelperService
{
    /**
     * Location-specific course templates for Isolo Lagos
     */
    private static array $courseTemplates = [
        'baking' => [
            'keywords' => ['baking course Isolo Lagos', 'bread making training Lagos', 'commercial baking certification Nigeria', 'pastry skills Isolo', 'artisan baking course Lagos'],
            'short_descriptions' => [
                'Master commercial baking and pastry techniques with hands-on training in Isolo, Lagos. Professional certificate included.',
                'Learn professional bread making, cake decoration, and pastry skills at our Isolo Lagos training center.',
                'Transform your baking passion into profit with comprehensive training in Isolo. Certificate upon completion.'
            ],
            'full_descriptions' => [
                'Transform your passion for baking into a profitable career with our comprehensive baking course in Isolo, Lagos. Learn commercial bread making, pastry techniques, cake decoration, and business fundamentals. Our experienced instructors provide hands-on training using modern equipment in our fully equipped bakery. Master food safety standards, recipe development, and cost calculation. Perfect for beginners and professionals looking to upgrade their skills.',
                'Develop professional baking expertise with our intensive course at our Isolo Lagos facility. Cover artisan bread making, commercial pastry production, cake decoration techniques, and bakery business management. Learn to operate professional ovens, mixers, and specialized equipment. Includes food safety certification, recipe costing, and marketing strategies for your baking business.',
                'Excel in commercial baking with our comprehensive program in Isolo, Lagos. Master traditional and modern baking techniques, from artisan breads to decorative cakes. Learn inventory management, quality control, and customer service for bakery operations. Hands-on training in our professional kitchen with industry-standard equipment and expert guidance.'
            ],
            'meta_descriptions' => [
                'Join our baking course in Isolo Lagos. Learn bread making, pastry & cake decoration. Professional training with certificate.',
                'Master baking skills in Isolo Lagos. Commercial training, hands-on practice. Enroll today for professional certification.',
                'Professional baking course Isolo Lagos. Learn pastry, bread making & business skills. Start your baking career now.'
            ],
            'meta_titles' => [
                'Baking Course Isolo Lagos | Professional Training',
                'Learn Baking Isolo Lagos | Pastry & Bread Course',
                'Baking Training Isolo | Commercial Skills Course'
            ]
        ],
        'cooking' => [
            'keywords' => ['cooking course Isolo Lagos', 'culinary training Nigeria', 'professional chef course Lagos', 'cooking school Isolo', 'culinary skills training Lagos'],
            'short_descriptions' => [
                'Learn professional cooking techniques and kitchen management in our comprehensive culinary course in Isolo, Lagos.',
                'Master culinary fundamentals, food preparation, and chef skills at our Isolo Lagos cooking school.',
                'Develop professional cooking expertise with hands-on training in Isolo. Career-focused culinary education.'
            ],
            'full_descriptions' => [
                'Develop your culinary expertise with our comprehensive cooking course in Isolo, Lagos. Master fundamental cooking techniques, food preparation, menu planning, and kitchen management. Our experienced chefs provide hands-on training in modern kitchen facilities. Learn knife skills, cooking methods, food safety, and cost control. Includes career guidance for restaurant and catering opportunities.',
                'Excel in professional cooking with our intensive culinary program in Isolo, Lagos. Cover advanced cooking techniques, international cuisines, kitchen operations, and staff management. Learn menu development, portion control, and restaurant-quality presentation. Hands-on training with commercial equipment and expert chef instructors.',
                'Build your culinary career with our comprehensive cooking course in Isolo, Lagos. Master classical cooking methods, modern techniques, and kitchen leadership skills. Learn food costing, inventory management, and quality standards. Practical training in our professional kitchen with industry-experienced instructors.'
            ],
            'meta_descriptions' => [
                'Professional cooking course in Isolo Lagos. Learn culinary skills, kitchen management & food safety. Enroll today.',
                'Master cooking techniques Isolo Lagos. Chef training, hands-on practice. Professional culinary certification.',
                'Culinary course Isolo Lagos. Learn professional cooking, menu planning & kitchen skills. Start your career.'
            ],
            'meta_titles' => [
                'Cooking Course Isolo Lagos | Professional Chef',
                'Learn Cooking Isolo Lagos | Culinary Training',
                'Chef Course Isolo | Professional Cooking Skills'
            ]
        ],
        'pastry' => [
            'keywords' => ['pastry course Isolo Lagos', 'dessert making training Lagos', 'chocolate work Nigeria', 'pastry chef certification Isolo', 'sugar craft course Lagos'],
            'short_descriptions' => [
                'Master French pastry techniques, dessert presentation, and chocolate work in our specialized pastry course in Isolo, Lagos.',
                'Learn professional pastry making, cake decoration, and dessert skills at our Isolo Lagos training center.',
                'Excel in pastry arts with comprehensive training in French techniques and modern dessert creation in Isolo.'
            ],
            'full_descriptions' => [
                'Excel in the art of pastry making with our specialized course in Isolo, Lagos. Learn French pastry techniques, dessert presentation, chocolate tempering, and sugar craft. Our professional pastry chefs guide you through hands-on training using industry-standard equipment. Master laminated doughs, cream preparations, and decorative techniques. Perfect for aspiring pastry chefs and bakery entrepreneurs.',
                'Master advanced pastry techniques with our comprehensive program in Isolo, Lagos. Cover classic French pastries, modern dessert trends, chocolate work, and artistic presentation. Learn cost calculation, portion control, and dessert menu development. Hands-on training in our professional pastry kitchen with specialized equipment.',
                'Develop expertise in pastry arts with our intensive course in Isolo, Lagos. Learn traditional and contemporary dessert making, from classic French pastries to modern plated desserts. Master chocolate techniques, sugar work, and decorative skills. Includes business guidance for pastry shop operations and career opportunities.'
            ],
            'meta_descriptions' => [
                'Pastry course in Isolo Lagos. Master French pastry, chocolate work & dessert presentation. Professional training.',
                'Learn pastry making Isolo Lagos. Dessert skills, chocolate techniques. Enroll for professional certification.',
                'Professional pastry course Isolo. French techniques, modern desserts & business skills. Start your career.'
            ],
            'meta_titles' => [
                'Pastry Course Isolo Lagos | French Pastry',
                'Learn Pastry Isolo Lagos | Dessert Training',
                'Pastry Training Isolo | Professional Desserts'
            ]
        ],
        'catering' => [
            'keywords' => ['catering course Isolo Lagos', 'event catering training Lagos', 'catering business Nigeria', 'large scale cooking Isolo', 'food service management Lagos'],
            'short_descriptions' => [
                'Start your catering business with our comprehensive catering course in Isolo, Lagos. Learn event planning and large-scale cooking.',
                'Master event catering, menu planning, and catering business management at our Isolo Lagos training center.',
                'Launch your catering venture with professional training in large-scale cooking and event management in Isolo.'
            ],
            'full_descriptions' => [
                'Launch your successful catering business with our comprehensive course in Isolo, Lagos. Learn large-scale cooking, event planning, menu costing, client management, and food safety for events. Our program includes practical training for weddings, corporate events, and parties. Master equipment usage, portion calculation, and service coordination. Includes business setup guidance and marketing strategies.',
                'Excel in event catering with our intensive program in Isolo, Lagos. Cover menu development for large groups, food production planning, event coordination, and client relations. Learn cost control, staff management, and quality assurance for catering operations. Hands-on training with commercial equipment and real event scenarios.',
                'Build your catering expertise with our comprehensive course in Isolo, Lagos. Master large-scale food preparation, event logistics, customer service, and business operations. Learn contract negotiation, pricing strategies, and marketing for catering services. Practical training includes wedding, corporate, and social event catering.'
            ],
            'meta_descriptions' => [
                'Catering course in Isolo Lagos. Learn event catering, large-scale cooking & business management. Start your venture.',
                'Master event catering Isolo Lagos. Business training, large-scale cooking. Professional certification available.',
                'Catering training Isolo Lagos. Learn event planning, food service & business skills. Launch your catering business.'
            ],
            'meta_titles' => [
                'Catering Course Isolo Lagos | Event Catering',
                'Learn Catering Isolo Lagos | Business Training',
                'Catering Training Isolo | Event Food Service'
            ]
        ],
        'hotel' => [
            'keywords' => ['hotel management course Lagos', 'hospitality training Isolo', 'front office course Nigeria', 'guest service training Lagos', 'hotel operations Isolo'],
            'short_descriptions' => [
                'Excel in hotel management and hospitality operations with our comprehensive hotel course in Isolo, Lagos.',
                'Master front office operations, guest relations, and hotel administration at our Isolo Lagos training center.',
                'Advance your hospitality career with professional hotel management training in Isolo, Lagos.'
            ],
            'full_descriptions' => [
                'Advance your hospitality career with our hotel management course in Isolo, Lagos. Master front office operations, guest relations, housekeeping standards, and hotel administration. Our program covers modern hotel software, customer service excellence, and industry best practices. Learn reservation systems, billing procedures, and guest complaint resolution. Ideal for hotel career aspirants and hospitality professionals.',
                'Excel in hotel operations with our comprehensive program in Isolo, Lagos. Cover front desk management, guest services, hotel marketing, and staff supervision. Learn revenue management, quality assurance, and hospitality standards. Hands-on training with hotel management software and real-world scenarios.',
                'Master hotel management with our intensive course in Isolo, Lagos. Learn front office procedures, guest relations, housekeeping coordination, and hotel business operations. Cover customer service standards, conflict resolution, and hospitality excellence. Includes career guidance and industry placement assistance.'
            ],
            'meta_descriptions' => [
                'Hotel management course in Isolo Lagos. Learn front office, guest service & hotel operations. Career-focused.',
                'Master hotel operations Isolo Lagos. Front office training, guest relations. Professional hospitality course.',
                'Hotel course Isolo Lagos. Learn hospitality management, guest service & front office operations. Enroll now.'
            ],
            'meta_titles' => [
                'Hotel Course Isolo Lagos | Hospitality Training',
                'Learn Hotel Management Isolo | Front Office',
                'Hotel Training Isolo Lagos | Guest Service'
            ]
        ],
        'restaurant' => [
            'keywords' => ['restaurant management course Lagos', 'food service training Isolo', 'restaurant operations Nigeria', 'dining service course Lagos', 'F&B management Isolo'],
            'short_descriptions' => [
                'Master restaurant operations and food service management with our comprehensive restaurant course in Isolo, Lagos.',
                'Learn dining service, kitchen coordination, and restaurant business management at our Isolo Lagos center.',
                'Excel in restaurant management with professional training in operations and customer service in Isolo.'
            ],
            'full_descriptions' => [
                'Build expertise in restaurant management with our comprehensive course in Isolo, Lagos. Learn dining service, kitchen operations, staff management, inventory control, and customer service. Our training covers POS systems, cost control, and restaurant marketing. Master table service, order coordination, and quality assurance. Perfect for restaurant managers and food service entrepreneurs.',
                'Excel in food service management with our intensive program in Isolo, Lagos. Cover restaurant operations, menu engineering, staff training, and customer relations. Learn financial management, marketing strategies, and quality control for dining establishments. Hands-on training with restaurant equipment and service scenarios.',
                'Master restaurant operations with our comprehensive course in Isolo, Lagos. Learn front-of-house management, kitchen coordination, staff supervision, and business administration. Cover customer service excellence, complaint resolution, and restaurant profitability. Includes business planning and marketing guidance.'
            ],
            'meta_descriptions' => [
                'Restaurant management course in Isolo Lagos. Learn dining service, operations & staff management. Enroll now.',
                'Master restaurant operations Isolo Lagos. Food service training, business skills. Professional certification.',
                'Restaurant course Isolo Lagos. Learn dining service, kitchen management & customer relations. Start career.'
            ],
            'meta_titles' => [
                'Restaurant Course Isolo Lagos | F&B Management',
                'Learn Restaurant Management Isolo | Dining',
                'Restaurant Training Isolo | Food Service'
            ]
        ],
        'barista' => [
            'keywords' => ['barista course Isolo Lagos', 'coffee making training Nigeria', 'espresso course Lagos', 'coffee shop skills Isolo', 'barista certification Lagos'],
            'short_descriptions' => [
                'Become a professional barista with our specialized coffee course in Isolo, Lagos. Learn espresso and latte art.',
                'Master coffee making, espresso techniques, and cafe operations at our Isolo Lagos barista training center.',
                'Excel in coffee craft with comprehensive barista training and latte art skills in Isolo, Lagos.'
            ],
            'full_descriptions' => [
                'Master the art of coffee making with our professional barista course in Isolo, Lagos. Learn espresso preparation, milk steaming, latte art, and coffee shop operations. Our hands-on training includes different brewing methods, coffee bean knowledge, and customer service skills. Master grinder calibration, extraction timing, and drink consistency. Perfect for coffee enthusiasts and café entrepreneurs.',
                'Excel in coffee craft with our intensive barista program in Isolo, Lagos. Cover espresso techniques, specialty drinks, latte art, and café management. Learn coffee origins, brewing science, and quality control. Hands-on training with professional espresso machines and café operations.',
                'Develop barista expertise with our comprehensive course in Isolo, Lagos. Master espresso extraction, milk techniques, coffee service, and shop operations. Learn menu development, cost control, and customer engagement for coffee businesses. Includes latte art training and café management skills.'
            ],
            'meta_descriptions' => [
                'Barista course in Isolo Lagos. Learn espresso, latte art & coffee shop operations. Professional certification.',
                'Master coffee making Isolo Lagos. Barista training, espresso skills. Enroll for professional development.',
                'Professional barista course Isolo. Coffee skills, latte art & cafe management. Start your coffee career.'
            ],
            'meta_titles' => [
                'Barista Course Isolo Lagos | Coffee Training',
                'Learn Barista Skills Isolo | Espresso Course',
                'Coffee Course Isolo Lagos | Barista Training'
            ]
        ],
        'cocktail' => [
            'keywords' => ['bartending course Isolo Lagos', 'cocktail making training Nigeria', 'mixology course Lagos', 'bar operations training Isolo', 'bartender certification Lagos'],
            'short_descriptions' => [
                'Learn professional bartending and cocktail making skills with our mixology course in Isolo, Lagos.',
                'Master cocktail preparation, bar operations, and mixology techniques at our Isolo Lagos training center.',
                'Excel in bartending with comprehensive training in cocktails, bar service, and customer relations in Isolo.'
            ],
            'full_descriptions' => [
                'Master the art of bartending and mixology with our comprehensive course in Isolo, Lagos. Learn cocktail recipes, bar operations, customer service, and responsible alcohol service. Our hands-on training covers classic and modern cocktails, bar equipment usage, and inventory management. Master garnishing techniques, drink presentation, and bar efficiency. Ideal for aspiring bartenders and hospitality professionals.',
                'Excel in mixology with our intensive bartending program in Isolo, Lagos. Cover cocktail creation, bar management, customer relations, and beverage cost control. Learn wine service, beer knowledge, and specialty drink preparation. Hands-on training with professional bar equipment and real service scenarios.',
                'Develop bartending expertise with our comprehensive course in Isolo, Lagos. Master cocktail techniques, bar operations, customer service, and beverage management. Learn flair bartending, inventory control, and bar profitability. Includes responsible service training and career placement assistance.'
            ],
            'meta_descriptions' => [
                'Bartending course in Isolo Lagos. Learn cocktail making, mixology & bar operations. Professional training.',
                'Master bartending Isolo Lagos. Cocktail skills, bar service training. Professional certification available.',
                'Mixology course Isolo Lagos. Learn bartending, cocktails & bar management. Start your bartending career.'
            ],
            'meta_titles' => [
                'Bartending Course Isolo Lagos | Mixology',
                'Learn Bartending Isolo | Cocktail Training',
                'Mixology Course Isolo Lagos | Bar Training'
            ]
        ]
    ];

    /**
     * Generate multiple short description options
     */
    public static function generateShortDescription(string $courseTitle): string
    {
        $title = strtolower($courseTitle);
        
        foreach (self::$courseTemplates as $courseType => $template) {
            if (strpos($title, $courseType) !== false) {
                return $template['short_descriptions'][array_rand($template['short_descriptions'])];
            }
        }
        
        // Generic short description for unmatched courses
        $cleanTitle = ucwords(str_replace(['-', '_'], ' ', $courseTitle));
        return "Master {$cleanTitle} with professional hands-on training in Isolo, Lagos. Certificate included upon completion.";
    }

    /**
     * Generate multiple full description options
     */
    public static function generateFullDescription(string $courseTitle): string
    {
        $title = strtolower($courseTitle);
        
        foreach (self::$courseTemplates as $courseType => $template) {
            if (strpos($title, $courseType) !== false) {
                return $template['full_descriptions'][array_rand($template['full_descriptions'])];
            }
        }
        
        // Generic full description for unmatched courses
        $cleanTitle = ucwords(str_replace(['-', '_'], ' ', $courseTitle));
        return "Excel in {$cleanTitle} with our comprehensive training program in Isolo, Lagos. Learn practical skills, industry best practices, and business fundamentals from experienced instructors. Our hands-on approach ensures you gain real-world experience using professional equipment and techniques. Perfect for beginners and professionals looking to advance their careers. Includes certification and career guidance upon completion.";
    }

    /**
     * Generate SEO-optimized meta title with strict character limit
     */
    public static function generateMetaTitle(string $courseTitle, int $maxLength = 55): string
    {
        $title = strtolower($courseTitle);
        
        foreach (self::$courseTemplates as $courseType => $template) {
            if (strpos($title, $courseType) !== false) {
                $metaTitle = $template['meta_titles'][array_rand($template['meta_titles'])];
                return self::truncateToLimit($metaTitle, $maxLength);
            }
        }
        
        // Generic title for unmatched courses
        $cleanTitle = ucwords(str_replace(['-', '_'], ' ', $courseTitle));
        $genericTitle = "{$cleanTitle} Course Isolo Lagos";
        return self::truncateToLimit($genericTitle, $maxLength);
    }

    /**
     * Generate transactional meta description with local keywords
     */
    public static function generateMetaDescription(string $courseTitle, string $description = '', int $maxLength = 145): string
    {
        $title = strtolower($courseTitle);
        
        foreach (self::$courseTemplates as $courseType => $template) {
            if (strpos($title, $courseType) !== false) {
                $metaDesc = $template['meta_descriptions'][array_rand($template['meta_descriptions'])];
                return self::truncateToLimit($metaDesc, $maxLength);
            }
        }
        
        // Generic meta description for unmatched courses
        $cleanTitle = ucwords(str_replace(['-', '_'], ' ', $courseTitle));
        $genericMeta = "Learn {$cleanTitle} in Isolo Lagos. Professional training with hands-on practice. Enroll today for certification.";
        
        return self::truncateToLimit($genericMeta, $maxLength);
    }

    /**
     * Generate relevant keywords with local SEO focus
     */
    public static function generateKeywords(string $courseTitle, string $description = ''): string
    {
        $title = strtolower($courseTitle);
        
        foreach (self::$courseTemplates as $courseType => $template) {
            if (strpos($title, $courseType) !== false) {
                $keywords = $template['keywords'];
                // Add some generic local keywords
                $keywords[] = strtolower($courseTitle) . ' training Lagos';
                $keywords[] = strtolower($courseTitle) . ' certification Nigeria';
                return implode(', ', array_unique($keywords));
            }
        }
        
        // Generic keywords for unmatched courses
        $cleanTitle = strtolower(str_replace(['-', '_'], ' ', $courseTitle));
        $genericKeywords = [
            $cleanTitle . ' course Isolo Lagos',
            $cleanTitle . ' training Lagos',
            $cleanTitle . ' certification Nigeria',
            $cleanTitle . ' school Isolo',
            'professional ' . $cleanTitle . ' Lagos',
            $cleanTitle . ' skills training',
            'learn ' . $cleanTitle . ' Lagos',
            $cleanTitle . ' course Nigeria'
        ];
        
        return implode(', ', array_unique($genericKeywords));
    }

    /**
     * Generate Open Graph title
     */
    public static function generateOGTitle(string $courseTitle): string
    {
        $cleanTitle = ucwords(str_replace(['-', '_'], ' ', $courseTitle));
        return "{$cleanTitle} - Professional Training | Isolo Lagos";
    }

    /**
     * Generate Open Graph description
     */
    public static function generateOGDescription(string $courseTitle, string $description = ''): string
    {
        if (!empty($description)) {
            $cleanDesc = strip_tags($description);
            return Str::limit($cleanDesc, 150);
        }
        
        return self::generateMetaDescription($courseTitle, $description, 150);
    }

    /**
     * Truncate text to specified limit while preserving words
     */
    private static function truncateToLimit(string $text, int $limit): string
    {
        if (strlen($text) <= $limit) {
            return $text;
        }
        
        // Find the last space within the limit
        $truncated = substr($text, 0, $limit);
        $lastSpace = strrpos($truncated, ' ');
        
        if ($lastSpace !== false) {
            return substr($truncated, 0, $lastSpace);
        }
        
        // If no space found, hard truncate
        return substr($text, 0, $limit - 3) . '...';
    }

    /**
     * Generate structured data (JSON-LD) for course - FIXED VERSION
     */
    public static function generateCourseSchema(array $courseData): array
    {
        $courseFee = $courseData['course_fee'] ?? 0;
        $discountedPrice = $courseData['discounted_price'] ?? null;
        $effectivePrice = $discountedPrice && $discountedPrice < $courseFee ? $discountedPrice : $courseFee;

        // Fixed Offer structure with proper category
        $offers = [
            '@type' => 'Offer',
            'price' => $effectivePrice,
            'priceCurrency' => 'NGN',
            'availability' => 'https://schema.org/InStock',
            'validFrom' => now()->format('Y-m-d'),
            'category' => 'Educational Services', // ✅ Fixed: Added proper category for Offer
        ];

        if ($discountedPrice && $discountedPrice < $courseFee) {
            $offers['priceValidUntil'] = now()->addMonths(3)->format('Y-m-d');
            $offers['priceSpecification'] = [
                '@type' => 'UnitPriceSpecification',
                'price' => $discountedPrice,
                'priceCurrency' => 'NGN',
                'referencePrice' => [
                    '@type' => 'UnitPriceSpecification',
                    'price' => $courseFee,
                    'priceCurrency' => 'NGN'
                ]
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $courseData['title'],
            'description' => $courseData['short_description'] ?? self::generateShortDescription($courseData['title']),
            'provider' => [
                '@type' => 'EducationalOrganization',
                'name' => 'Catering Academy',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => 'NG',
                    'addressLocality' => 'Lagos',
                    'addressRegion' => 'Isolo'
                ],
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'contactType' => 'Admissions',
                    'availableLanguage' => 'English'
                ]
            ],
            'timeRequired' => 'P' . (self::extractWeeks($courseData['duration_weeks'] ?? '4 weeks')) . 'W',
            'offers' => $offers,
            'hasCourseInstance' => [
                '@type' => 'CourseInstance',
                'courseMode' => 'blended',
                'courseSchedule' => self::generateCourseSchedule($courseData), // ✅ Fixed: Added proper courseSchedule
                'courseWorkload' => self::generateCourseWorkload($courseData), // ✅ Added courseWorkload as alternative
                'instructor' => [
                    '@type' => 'Person',
                    'name' => 'Professional Instructors',
                    'jobTitle' => 'Certified Industry Expert'
                ],
                'location' => [
                    '@type' => 'Place',
                    'name' => 'Catering Academy Campus',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'addressCountry' => 'NG',
                        'addressLocality' => 'Lagos',
                        'addressRegion' => 'Isolo'
                    ]
                ]
            ],
            'educationalCredentialAwarded' => ($courseData['has_certificate'] ?? true) ? [
                '@type' => 'EducationalOccupationalCredential',
                'name' => 'Certificate of Completion',
                'credentialCategory' => 'Professional Certificate'
            ] : null,
            'coursePrerequisites' => 'Basic interest in culinary arts or hospitality industry',
            'teaches' => self::generateTeachingPoints($courseData['title']),
            'inLanguage' => 'en',
            'isAccessibleForFree' => false,
            'learningResourceType' => 'Course',
            'educationalLevel' => 'Professional Training',
            'audience' => [
                '@type' => 'EducationalAudience',
                'educationalRole' => ['student', 'professional']
            ]
        ];
    }

    /**
     * Generate course schedule based on course data
     */
   private static function generateCourseSchedule(array $courseData): array
{
    $duration = $courseData['duration_weeks'] ?? '4 weeks';
    $weeks = self::extractWeeks($duration);

    // Define start and end date if you have those dates, else use placeholders or omit
    $startDate = $courseData['start_date'] ?? date('Y-m-d');
    $endDate = $courseData['end_date'] ?? date('Y-m-d', strtotime("+{$weeks} weeks", strtotime($startDate)));

    if ($weeks <= 2) {
        return [
            '@type' => 'Schedule',
            'duration' => 'PT7H', // e.g., 7 hours per day
            'repeatFrequency' => 'Daily',   // Textual frequency preferred by Google
            'repeatCount' => 10,             // 2 weeks * 5 days per week
            'startDate' => $startDate,
            'endDate' => $endDate,
            'name' => 'Monday to Friday, 9:00 AM - 4:00 PM',
        ];
    } elseif ($weeks <= 4) {
        return [
            '@type' => 'Schedule',
            'duration' => 'PT5H',
            'repeatFrequency' => 'Weekly',
            'repeatCount' => 8,              // 4 weeks * 2 sessions per week
            'startDate' => $startDate,
            'endDate' => $endDate,
            'name' => 'Tuesdays and Thursdays, 10:00 AM - 3:00 PM',
        ];
    } elseif ($weeks <= 8) {
        return [
            '@type' => 'Schedule',
            'duration' => 'PT4H',
            'repeatFrequency' => 'Weekly',
            'repeatCount' => 16,             // 8 weeks * 2 sessions per week
            'startDate' => $startDate,
            'endDate' => $endDate,
            'name' => 'Mondays and Wednesdays, 9:00 AM - 1:00 PM',
        ];
    } else {
        return [
            '@type' => 'Schedule',
            'duration' => 'PT7H',
            'repeatFrequency' => 'Weekly',
            'repeatCount' => $weeks,         // 1 session per week for X weeks
            'startDate' => $startDate,
            'endDate' => $endDate,
            'name' => 'Saturdays, 9:00 AM - 4:00 PM',
        ];
    }
}



    /**
     * Generate course workload based on course data
     */
    private static function generateCourseWorkload(array $courseData): string
    {
        $duration = $courseData['duration_weeks'] ?? '4 weeks';
        $weeks = self::extractWeeks($duration);
        
        // Calculate total hours based on duration
        $hoursPerWeek = 8; // Default hours per week
        $totalHours = $weeks * $hoursPerWeek;
        
        return "PT{$totalHours}H"; // ISO 8601 duration format
    }

    /**
     * Extract weeks from duration string
     */
    private static function extractWeeks(string $duration): int
    {
        preg_match('/(\d+)/', $duration, $matches);
        return isset($matches[1]) ? (int) $matches[1] : 4;
    }

    /**
     * Generate teaching points based on course title
     */
    private static function generateTeachingPoints(string $courseTitle): array
    {
        $title = strtolower($courseTitle);
        
        $teachingPoints = [
            'baking' => [
                'Commercial bread making techniques',
                'Pastry and cake decoration skills',
                'Food safety and hygiene standards',
                'Bakery business management',
                'Equipment operation and maintenance'
            ],
            'cooking' => [
                'Professional cooking techniques',
                'Kitchen safety and sanitation',
                'Menu planning and food costing',
                'Kitchen management and leadership',
                'Food presentation and plating'
            ],
            'pastry' => [
                'French pastry techniques',
                'Chocolate work and tempering',
                'Sugar craft and decoration',
                'Dessert presentation skills',
                'Pastry business operations'
            ],
            'catering' => [
                'Large-scale food production',
                'Event planning and coordination',
                'Catering business management',
                'Client relations and service',
                'Food safety for events'
            ],
            'hotel' => [
                'Front office operations',
                'Guest relations and service',
                'Hotel administration systems',
                'Housekeeping coordination',
                'Hospitality excellence standards'
            ],
            'restaurant' => [
                'Restaurant operations management',
                'Dining service standards',
                'Staff training and supervision',
                'Customer service excellence',
                'Food and beverage cost control'
            ],
            'barista' => [
                'Espresso preparation techniques',
                'Latte art and milk steaming',
                'Coffee knowledge and origins',
                'Café operations and service',
                'Equipment maintenance and calibration'
            ],
            'cocktail' => [
                'Classic and modern cocktail recipes',
                'Bar operations and service',
                'Responsible alcohol service',
                'Customer relations and hospitality',
                'Inventory management and cost control'
            ]
        ];
        
        foreach ($teachingPoints as $type => $points) {
            if (strpos($title, $type) !== false) {
                return $points;
            }
        }
        
        return [
            'Professional industry techniques',
            'Safety and hygiene standards',
            'Business and operational skills',
            'Customer service excellence',
            'Career development guidance'
        ];
    }

    /**
     * Validate SEO field lengths
     */
    public static function validateSeoFields(array $data): array
    {
        $errors = [];

        if (isset($data['meta_title']) && strlen($data['meta_title']) > 55) {
            $errors['meta_title'] = 'Meta title should be 55 characters or less';
        }

        if (isset($data['meta_description']) && strlen($data['meta_description']) > 145) {
            $errors['meta_description'] = 'Meta description should be 145 characters or less';
        }

        if (isset($data['og_title']) && strlen($data['og_title']) > 60) {
            $errors['og_title'] = 'Open Graph title should be 60 characters or less';
        }

        if (isset($data['og_description']) && strlen($data['og_description']) > 155) {
            $errors['og_description'] = 'Open Graph description should be 155 characters or less';
        }

        if (isset($data['short_description']) && strlen($data['short_description']) > 200) {
            $errors['short_description'] = 'Short description should be 200 characters or less';
        }
        
        return $errors;
    }
}