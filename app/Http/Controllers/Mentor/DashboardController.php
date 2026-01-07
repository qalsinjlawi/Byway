<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $mentor = auth()->user()->mentor;

        if (!$mentor) {
            return redirect()->route('dashboard')->with('error', 'Mentor profile not found');
        }

        // Statistics
        $totalCourses = $mentor->courses()->count();
        $publishedCourses = $mentor->courses()->where('status', 'published')->count();
        $totalStudents = $mentor->courses()->sum('students_count');
        $averageRating = $mentor->courses()->avg('rating');

        // Recent courses
        $recentCourses = $mentor->courses()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        // Recent enrollments
        $recentEnrollments = Enrollment::whereHas('course', function($query) use ($mentor) {
                $query->where('mentor_id', $mentor->id);
            })
            ->with(['user', 'course'])
            ->latest()
            ->take(10)
            ->get();

        // Recent reviews
        $recentReviews = Review::whereHas('course', function($query) use ($mentor) {
                $query->where('mentor_id', $mentor->id);
            })
            ->with(['user', 'course'])
            ->latest()
            ->take(10)
            ->get();

        // Revenue calculation
        $totalRevenue = Order::where('status', 'completed')
            ->whereHas('items.course', function($query) use ($mentor) {
                $query->where('mentor_id', $mentor->id);
            })
            ->with('items')
            ->get()
            ->sum(function($order) use ($mentor) {
                return $order->items()
                    ->whereHas('course', function($q) use ($mentor) {
                        $q->where('mentor_id', $mentor->id);
                    })
                    ->sum('price');
            });

        return view('mentor.dashboard', compact(
            'mentor',
            'totalCourses',
            'publishedCourses',
            'totalStudents',
            'averageRating',
            'recentCourses',
            'recentEnrollments',
            'recentReviews',
            'totalRevenue'
        ));
    }
}