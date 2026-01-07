<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $mentor = auth()->user()->mentor;

        $query = Enrollment::whereHas('course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->with(['user', 'course']);

        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $enrollments = $query->latest()->paginate(20);
        $courses = $mentor->courses()->get();

        return view('mentor.students.index', compact('enrollments', 'courses'));
    }

    public function show(User $student)
    {
        $mentor = auth()->user()->mentor;

        $enrollments = Enrollment::where('user_id', $student->id)
            ->whereHas('course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->with(['course.chapters.lessons', 'course.reviews'])
            ->get();

        if ($enrollments->isEmpty()) {
            return redirect()->route('mentor.students.index')->with('error', 'Student not found');
        }

        $completedLessons = $student->lessonProgress()
            ->where('completed', true)
            ->whereHas('lesson.chapter.course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->count();

        $reviews = $student->reviews()
            ->whereHas('course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->with('course')
            ->get();

        return view('mentor.students.show', compact('student', 'enrollments', 'completedLessons', 'reviews'));
    }

    public function courseStudents(Course $course)
    {
        $this->authorize('view', $course);

        $students = User::whereHas('enrollments', function($q) use ($course) {
                $q->where('course_id', $course->id);
            })
            ->with(['enrollments' => function($q) use ($course) {
                $q->where('course_id', $course->id);
            }])
            ->withCount(['lessonProgress' => function($q) use ($course) {
                $q->where('completed', true)
                  ->whereHas('lesson.chapter', function($q2) use ($course) {
                      $q2->where('course_id', $course->id);
                  });
            }])
            ->paginate(20);

        return view('mentor.students.course', compact('course', 'students'));
    }
}