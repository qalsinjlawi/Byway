<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Course;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with(['course.mentor.user', 'course.category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(12);
        
        return view('enrollments.index', compact('enrollments'));
    }

    public function show(Enrollment $enrollment)
    {
        if ($enrollment->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        $enrollment->load(['course.chapters.lessons', 'course.mentor.user']);
        
        return view('enrollments.show', compact('enrollment'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $exists = Enrollment::where('user_id', auth()->id())
            ->where('course_id', $validated['course_id'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('info', 'Already enrolled in this course');
        }

        $enrollment = Enrollment::create([
            'user_id' => auth()->id(),
            'course_id' => $validated['course_id'],
            'enrolled_at' => now(),
        ]);

        $course = Course::find($validated['course_id']);
        $course->increment('students_count');

        return redirect()->route('enrollments.show', $enrollment)->with('success', 'Enrolled successfully');
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        if ($enrollment->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        $validated = $request->validate([
            'completed' => 'boolean',
        ]);

        if ($request->has('completed') && $request->completed) {
            $enrollment->update(['completed_at' => now()]);
        } else {
            $enrollment->update(['completed_at' => null]);
        }

        return redirect()->route('enrollments.show', $enrollment)->with('success', 'Enrollment updated successfully');
    }

    public function destroy(Enrollment $enrollment)
    {
        if ($enrollment->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        $course = Course::find($enrollment->course_id);
        $course->decrement('students_count');

        $enrollment->delete();
        
        return redirect()->route('enrollments.index')->with('success', 'Enrollment cancelled successfully');
    }
}