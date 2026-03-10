<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run()
    {
        $courses = [
            [
                'title' => 'Professional Culinary Arts',
                'description' => 'Master the art of professional cooking and food service management. Learn from industry experts, develop culinary skills, and prepare for a successful career in the hospitality and catering industry with hands-on training and comprehensive curriculum.',
                'short_description' => 'Master professional cooking and food service management with hands-on training.',
                'image' => 'courses/culinary-arts.jpg',
                'outline' => [
                    'Culinary Fundamentals & Kitchen Safety',
                    'Knife Skills & Food Preparation Techniques',
                    'Cooking Methods & Heat Management',
                    'Menu Planning & Recipe Development',
                    'Baking & Pastry Fundamentals',
                    'Food Service & Restaurant Operations',
                    'Catering & Event Management',
                    'Food Cost Control & Business Management'
                ],
                'duration_weeks' => 12,
                'course_fee' => 700000.00,
                'discounted_price' => 600000.00, // 100k discount
                'registration_fee' => 65000.00,
                'hostel_fee' => 140500.00,
                'has_certificate' => true,
                'has_hostel_option' => true,
                'category' => 'culinary',
                'is_active' => true,
                'is_featured' => true,
                'meta_keywords' => 'culinary arts, professional cooking, chef training, catering course, cooking school',
            ],
            [
                'title' => 'Pastry & Baking Arts',
                'description' => 'Master the art of professional baking and pastry creation with comprehensive training in techniques, ingredients, and presentation.',
                'short_description' => 'Master professional baking and pastry creation techniques.',
                'image' => 'courses/pastry-baking.jpg',
                'outline' => [
                    'Baking Fundamentals',
                    'Pastry Techniques',
                    'Cake Decoration',
                    'Bread Making',
                    'Dessert Presentation'
                ],
                'duration_weeks' => 10,
                'course_fee' => 600000.00,
                'discounted_price' => 500000.00, // 100k discount
                'registration_fee' => 65000.00,
                'hostel_fee' => 140500.00,
                'has_certificate' => true,
                'has_hostel_option' => true,
                'category' => 'baking',
                'is_active' => true,
                'is_featured' => false,
                'meta_keywords' => 'pastry arts, baking course, cake decoration, bread making, dessert training',
            ],
            [
                'title' => 'Event Planning & Management',
                'description' => 'Learn comprehensive event planning and management skills for successful career in the events industry.',
                'short_description' => 'Learn comprehensive event planning and management skills.',
                'image' => 'courses/event-planning.jpg',
                'outline' => [
                    'Event Planning Fundamentals',
                    'Venue Selection & Management',
                    'Budget Planning & Cost Control',
                    'Vendor Management',
                    'Event Marketing & Promotion'
                ],
                'duration_weeks' => 8,
                'course_fee' => 450000.00,
                'discounted_price' => 0, // No discount
                'registration_fee' => 50000.00,
                'hostel_fee' => 140500.00,
                'has_certificate' => true,
                'has_hostel_option' => true,
                'category' => 'event-management',
                'is_active' => true,
                'is_featured' => false,
                'meta_keywords' => 'event planning, event management, wedding planning, corporate events',
            ]
        ];

        foreach ($courses as $course) {
            Course::create($course);
        }
    }
}