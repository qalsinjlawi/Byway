<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    public function index()
    {
        $mentor = auth()->user()->mentor;

        $courses = $mentor->courses()
            ->with('category')
            ->withCount('enrollments', 'reviews')
            ->latest()
            ->paginate(12);

        return view('mentor.courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $this->authorize('view', $course);

        $course->load([
            'category',
            'chapters.lessons',
            'enrollments.user',
            'reviews.user'
        ]);

        return view('mentor.courses.show', compact('course'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('mentor.courses.create', compact('categories'));
    }

    public function store(StoreCourseRequest $request)
    {
        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['title']);
        $validated['mentor_id'] = auth()->user()->mentor->id;

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        $course = Course::create($validated);

        auth()->user()->mentor()->increment('total_courses');

        return redirect()->route('mentor.courses.show', $course)->with('success', 'Course created successfully');
    }

    public function edit(Course $course)
    {
        $this->authorize('update', $course);

        $categories = Category::all();
        return view('mentor.courses.edit', compact('course', 'categories'));
    }

    public function update(UpdateCourseRequest $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validated();

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('image')) {
            if ($course->image) {
                Storage::delete($course->image);
            }
            $validated['image'] = $request->file('image')->store('courses', 'public');
        }

        $course->update($validated);

        return redirect()->route('mentor.courses.show', $course)->with('success', 'Course updated successfully');
    }

    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        if ($course->image) {
            Storage::delete($course->image);
        }

        $course->delete();

        auth()->user()->mentor()->decrement('total_courses');

        return redirect()->route('mentor.courses.index')->with('success', 'Course deleted successfully');
    }
}