<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Course;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Course $course)
    {
        $reviews = $course->reviews()->with('user')->latest()->paginate(10);
        
        return view('reviews.index', compact('course', 'reviews'));
    }

    public function show(Review $review)
    {
        $review->load(['user', 'course']);
        
        return view('reviews.show', compact('review'));
    }

    public function create(Course $course)
    {
        $hasEnrolled = $course->enrollments()->where('user_id', auth()->id())->exists();
        
        if (!$hasEnrolled) {
            return redirect()->back()->with('error', 'You must enroll in this course to leave a review');
        }

        $hasReviewed = $course->reviews()->where('user_id', auth()->id())->exists();
        
        if ($hasReviewed) {
            return redirect()->back()->with('error', 'You have already reviewed this course');
        }
        
        return view('reviews.create', compact('course'));
    }

    public function store(StoreReviewRequest $request, Course $course)
    {
        $hasEnrolled = $course->enrollments()->where('user_id', auth()->id())->exists();
        
        if (!$hasEnrolled) {
            return redirect()->back()->with('error', 'You must enroll in this course to leave a review');
        }

        $hasReviewed = $course->reviews()->where('user_id', auth()->id())->exists();
        
        if ($hasReviewed) {
            return redirect()->back()->with('error', 'You have already reviewed this course');
        }

        $validated = $request->validated();

        $review = Review::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        $avgRating = $course->reviews()->avg('rating');
        $course->update(['rating' => round($avgRating, 2)]);

        return redirect()->route('courses.show', $course)->with('success', 'Review submitted successfully');
    }

    public function edit(Review $review)
    {
        if ($review->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        return view('reviews.edit', compact('review'));
    }

    public function update(UpdateReviewRequest $request, Review $review)
    {
        $validated = $request->validated();

        $review->update($validated);

        $avgRating = $review->course->reviews()->avg('rating');
        $review->course->update(['rating' => round($avgRating, 2)]);

        return redirect()->route('courses.show', $review->course_id)->with('success', 'Review updated successfully');
    }

    public function destroy(Review $review)
    {
        if ($review->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        $courseId = $review->course_id;
        $review->delete();

        $course = Course::find($courseId);
        $avgRating = $course->reviews()->avg('rating');
        $course->update(['rating' => $avgRating ? round($avgRating, 2) : 0]);
        
        return redirect()->route('courses.show', $courseId)->with('success', 'Review deleted successfully');
    }
}