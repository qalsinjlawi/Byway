<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\CourseChapter;
use App\Models\Course;
use App\Http\Requests\StoreChapterRequest;
use App\Http\Requests\UpdateChapterRequest;

class ChapterController extends Controller
{
    public function index(Course $course)
    {
        $this->authorize('view', $course);

        $chapters = $course->chapters()
            ->withCount('lessons')
            ->orderBy('order')
            ->get();

        return view('mentor.chapters.index', compact('course', 'chapters'));
    }

    public function show(CourseChapter $chapter)
    {
        $this->authorize('view', $chapter->course);

        $chapter->load(['course', 'lessons' => function($query) {
            $query->orderBy('order');
        }]);

        return view('mentor.chapters.show', compact('chapter'));
    }

    public function create(Course $course)
    {
        $this->authorize('update', $course);

        return view('mentor.chapters.create', compact('course'));
    }

    public function store(StoreChapterRequest $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validated();
        $validated['course_id'] = $course->id;

        $chapter = CourseChapter::create($validated);

        return redirect()->route('mentor.chapters.show', $chapter)->with('success', 'Chapter created successfully');
    }

    public function edit(CourseChapter $chapter)
    {
        $this->authorize('update', $chapter->course);

        return view('mentor.chapters.edit', compact('chapter'));
    }

    public function update(UpdateChapterRequest $request, CourseChapter $chapter)
    {
        $this->authorize('update', $chapter->course);

        $validated = $request->validated();

        $chapter->update($validated);

        return redirect()->route('mentor.chapters.show', $chapter)->with('success', 'Chapter updated successfully');
    }

    public function destroy(CourseChapter $chapter)
    {
        $this->authorize('delete', $chapter->course);

        $courseId = $chapter->course_id;
        $chapter->delete();

        return redirect()->route('mentor.courses.show', $courseId)->with('success', 'Chapter deleted successfully');
    }
}