<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\SeoHelperService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of courses (Academy page)
     */
    public function index(Request $request)
    {
        $courses = Course::active()
            ->when($request->search, function ($query, $search) {
                return $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            })
            ->when($request->featured, function ($query) {
                return $query->where('is_featured', true);
            })
            ->ordered()
            ->get(); // Get all for academy page

        // SEO for courses index page
        $seoData = [
            'title' => 'Professional Culinary & Hospitality Courses | Catering Academy',
            'description' => 'Discover our comprehensive range of professional culinary and hospitality courses. Expert training, certification, and job placement support in Nigeria\'s premier catering academy.',
            'keywords' => 'culinary training Lagos, chef training, catering academy, professional cooking courses, hotel management training',
            'canonical' => route('academy'),
        ];

        return view('courses.academy', compact('courses', 'seoData'));
    }

    /**
     * Display a specific course
     */
    public function show(Course $course)
    {
        // Get related courses (same category or featured)
        $relatedCourses = Course::active()
            ->where('id', '!=', $course->id)
            ->where('is_featured', true)
            ->limit(6)
            ->get();

        // Generate SEO data
        $seoData = [
            'title' => $course->meta_title,
            'description' => $course->meta_description,
            'keywords' => $course->meta_keywords,
            'canonical' => $course->canonical_url ?: route('academy.course.details', $course->slug),
            'og_title' => $course->og_title,
            'og_description' => $course->og_description,
            'og_image' => $course->image ? asset('storage/' . $course->image) : asset('/images/default-course-og.jpg'),
            'og_url' => route('academy.course.details', $course->slug),
            'schema_markup' => $course->schema_markup ?: $course->generateSchemaMarkup(),
        ];

        return view('courses.academy-course-details', compact('course', 'relatedCourses', 'seoData'));
    }

    /**
     * API endpoint to get course suggestions based on title
     */
    public function getSuggestions(Request $request): JsonResponse
    {
        $title = $request->input('title', '');
        
        if (empty($title)) {
            return response()->json([
                'success' => false,
                'message' => 'Title is required'
            ], 400);
        }

        $suggestions = [
            'short_description' => $this->generateShortDescription($title),
            'meta_title' => SeoHelperService::generateMetaTitle($title),
            'meta_description' => SeoHelperService::generateMetaDescription($title),
            'meta_keywords' => SeoHelperService::generateKeywords($title),
            'slug' => Str::slug($title),
        ];

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions
        ]);
    }

    /**
     * Generate multiple description options for a course title
     */
    public function getDescriptionOptions(Request $request): JsonResponse
    {
        $title = $request->input('title', '');
        
        if (empty($title)) {
            return response()->json([
                'success' => false,
                'message' => 'Title is required'
            ], 400);
        }

        $options = $this->generateDescriptionOptions($title);

        return response()->json([
            'success' => true,
            'options' => $options
        ]);
    }

    /**
     * Validate SEO fields
     */
    public function validateSeo(Request $request): JsonResponse
    {
        $data = $request->all();
        $errors = SeoHelperService::validateSeoFields($data);

        if (!empty($errors)) {
            return response()->json([
                'success' => false,
                'errors' => $errors
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'SEO fields are valid'
        ]);
    }

    /**
     * Generate short description for course
     */
    private function generateShortDescription(string $title): string
    {
        $baseDescription = SeoHelperService::generateDescriptionFromTitle($title);
        return Str::limit($baseDescription, 200);
    }

    /**
     * Generate multiple description options
     */
    private function generateDescriptionOptions(string $title): array
    {
        $title = strtolower($title);
        $options = [];

        // Option 1: Professional focus
        $options[] = [
            'type' => 'Professional',
            'short' => "Master professional {$title} skills with expert training and industry certification at Nigeria's leading culinary academy.",
            'long' => "Elevate your career with our comprehensive {$title} program. Learn from industry experts, gain hands-on experience, and earn recognized certification. Our training combines theoretical knowledge with practical skills, preparing you for success in Nigeria's thriving hospitality industry.",
        ];

        // Option 2: Career-focused
        $options[] = [
            'type' => 'Career-Focused',
            'short' => "Launch your {$title} career with hands-on training, expert instruction, and job placement support.",
            'long' => "Transform your passion into a successful career with our {$title} program. Our comprehensive curriculum covers essential skills, industry standards, and business fundamentals. Benefit from experienced instructors, modern facilities, and dedicated career support to help you succeed in the competitive hospitality market.",
        ];

        // Option 3: Skill-building
        $options[] = [
            'type' => 'Skill-Building',
            'short' => "Develop expertise in {$title} through comprehensive training designed for modern industry demands.",
            'long' => "Build the skills employers demand with our {$title} program. Our curriculum is designed in partnership with industry professionals to ensure relevance and relevance and effectiveness. Gain practical experience, learn current techniques, and develop the confidence to excel in your chosen field.",
        ];

        return $options;
    }
}