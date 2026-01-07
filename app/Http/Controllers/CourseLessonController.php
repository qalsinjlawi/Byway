<?php

namespace App\Http\Controllers;

use App\Models\CourseLesson;

class CourseLessonController extends Controller
{
    public function show(CourseLesson $lesson)
    {
        // Only show if course is published
        if ($lesson->chapter->course->status !== 'published') {
            abort(404);
        }

        // Check if lesson is free or user is enrolled
        if (!$lesson->is_free) {
            $isEnrolled = $lesson->chapter->course->enrollments()
                ->where('user_id', auth()->id())
                ->exists();

            if (!$isEnrolled) {
                return redirect()->back()->with('error', 'You must enroll in this course to access this lesson');
            }
        }

        $lesson->load(['chapter.course', 'progress' => function($query) {
            $query->where('user_id', auth()->id());
        }]);
        
        return view('lessons.show', compact('lesson'));
    }
}