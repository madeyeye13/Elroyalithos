<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
{
    $images = Gallery::orderBy('index', 'asc')->get();

    $seo = [
        'title' => 'Our Gallery - Elroyalithos',
        'description' => 'Explore inspiring photos from our culinary and catering training institute at Elroyalithos.',
        'keywords' => ['gallery', 'photos', 'catering school', 'training'],
        'canonical_url' => url('/gallery'),
        'og_title' => 'Our Gallery - Elroyalithos',
        'og_description' => 'See photos of our classrooms, students, and events.',
        'og_image' => asset('images/gallery-cover.jpg'),
        'twitter_card' => 'summary_large_image',
        'twitter_title' => 'Our Gallery - Elroyalithos',
        'twitter_description' => 'Inspiring images of Elroyalithos in action.',
        'twitter_image' => asset('images/gallery-cover.jpg'),
    ];

    return view('gallery', compact('images', 'seo'));
}

}