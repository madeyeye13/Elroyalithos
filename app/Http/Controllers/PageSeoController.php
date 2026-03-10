<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageSeoController extends Controller
{
    public function home()
    {
        $seo = [
            'title' => 'Elroyalithos Catering Institute - Culinary Excellence & Training',
            'description' => 'Empowering future chefs with hands-on culinary training, expert mentorship, and world-class facilities.',
            'canonical_url' => url('/'),
        ];

        return view('pages.home', compact('seo'));
    }

    public function about()
    {
        $seo = [
            'title' => 'About Elroyalithos Catering Institute',
            'description' => 'Discover our mission, vision, and how we equip chefs with the skills and knowledge to thrive in the culinary industry.',
            'canonical_url' => url('/about'),
        ];

        return view('pages.about', compact('seo'));
    }

    public function contact()
    {
        $seo = [
            'title' => 'Contact Us - Elroyalithos Catering Institute',
            'description' => 'Get in touch with our team for course inquiries, admissions, and partnership opportunities.',
            'canonical_url' => url('/contact'),
        ];

        return view('pages.contact', compact('seo'));
    }

    public function gallery()
    {
        $seo = [
            'title' => 'Photo Gallery - Elroyalithos Catering Institute',
            'description' => 'Explore images of our state-of-the-art kitchen facilities, student projects, and events.',
            'canonical_url' => url('/gallery'),
        ];

        return view('pages.gallery', compact('seo'));
    }

    public function generalCourses()
    {
        $seo = [
            'title' => 'General Courses - Elroyalithos Catering Institute',
            'description' => 'Browse our wide range of general culinary and hospitality courses designed to build essential skills.',
            'canonical_url' => url('/general-courses'),
        ];

        return view('pages.general-courses', compact('seo'));
    }

    public function eLearning()
    {
        $seo = [
            'title' => 'E-Learning - Elroyalithos Catering Institute',
            'description' => 'Advance your culinary skills from anywhere with our flexible, accredited online programs.',
            'canonical_url' => url('/e-learning'),
        ];

        return view('pages.e-learning', compact('seo'));
    }

    public function tuitionFee()
    {
        $seo = [
            'title' => 'Tuition & Fees - Elroyalithos Catering Institute',
            'description' => 'Find details about our affordable tuition fees, available discounts, and payment options.',
            'canonical_url' => url('/tuition-fee'),
        ];

        return view('pages.tuition-fee', compact('seo'));
    }
}
