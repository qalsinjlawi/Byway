<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use App\Models\Mentor;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Featured Courses (Top rated published courses)
        $featuredCourses = Course::where('status', 'published')
            ->where('rating', '>=', 4)
            ->with(['mentor.user', 'category'])
            ->orderByDesc('rating')
            ->take(8)
            ->get();

        // Latest Courses
        $latestCourses = Course::where('status', 'published')
            ->with(['mentor.user', 'category'])
            ->latest()
            ->take(6)
            ->get();

        // Popular Courses (Most students)
        $popularCourses = Course::where('status', 'published')
            ->with(['mentor.user', 'category'])
            ->orderByDesc('students_count')
            ->take(6)
            ->get();

        // Categories
        $categories = Category::withCount('courses')
            ->take(8)
            ->get();

        // Top Mentors
        $topMentors = Mentor::where('status', 'active')
            ->with('user')
            ->orderByDesc('rating')
            ->orderByDesc('total_students')
            ->take(6)
            ->get();

        // Statistics
        $stats = [
            'total_courses' => Course::where('status', 'published')->count(),
            'total_students' => Course::sum('students_count'),
            'total_mentors' => Mentor::where('status', 'active')->count(),
            'total_reviews' => Review::count(),
        ];

        // Recent Reviews
        $recentReviews = Review::with(['user', 'course'])
            ->where('rating', '>=', 4)
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact(
            'featuredCourses',
            'latestCourses',
            'popularCourses',
            'categories',
            'topMentors',
            'stats',
            'recentReviews'
        ));
    }
}