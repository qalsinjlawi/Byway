<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['mentor.user', 'category'])
            ->where('status', 'published');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $courses = $query->latest()->paginate(12);
        $categories = Category::all();

        return view('courses.index', compact('courses', 'categories'));
    }

    public function show(Course $course)
    {
        // Only show published courses to students
        if ($course->status !== 'published') {
            abort(404);
        }

        $course->load([
            'mentor.user',
            'category',
            'chapters.lessons',
            'reviews.user',
            'enrollments'
        ]);

        return view('courses.show', compact('course'));
    }
}