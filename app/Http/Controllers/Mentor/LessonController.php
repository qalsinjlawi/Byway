<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\CourseLesson;
use App\Models\CourseChapter;
use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;

class LessonController extends Controller
{
    public function index(CourseChapter $chapter)
    {
        $this->authorize('view', $chapter->course);

        $lessons = $chapter->lessons()->orderBy('order')->get();

        return view('mentor.lessons.index', compact('chapter', 'lessons'));
    }

    public function show(CourseLesson $lesson)
    {
        $this->authorize('view', $lesson->chapter->course);

        $lesson->load(['chapter.course', 'progress']);

        return view('mentor.lessons.show', compact('lesson'));
    }

    public function create(CourseChapter $chapter)
    {
        $this->authorize('update', $chapter->course);

        return view('mentor.lessons.create', compact('chapter'));
    }

    public function store(StoreLessonRequest $request, CourseChapter $chapter)
    {
        $this->authorize('update', $chapter->course);

        $validated = $request->validated();
        $validated['chapter_id'] = $chapter->id;
        $validated['is_free'] = $request->has('is_free');

        $lesson = CourseLesson::create($validated);

        return redirect()->route('mentor.lessons.show', $lesson)->with('success', 'Lesson created successfully');
    }

    public function edit(CourseLesson $lesson)
    {
        $this->authorize('update', $lesson->chapter->course);

        return view('mentor.lessons.edit', compact('lesson'));
    }

    public function update(UpdateLessonRequest $request, CourseLesson $lesson)
    {
        $this->authorize('update', $lesson->chapter->course);

        $validated = $request->validated();
        $validated['is_free'] = $request->has('is_free');

        $lesson->update($validated);

        return redirect()->route('mentor.lessons.show', $lesson)->with('success', 'Lesson updated successfully');
    }

    public function destroy(CourseLesson $lesson)
    {
        $this->authorize('delete', $lesson->chapter->course);

        $chapterId = $lesson->chapter_id;
        $lesson->delete();

        return redirect()->route('mentor.chapters.show', $chapterId)->with('success', 'Lesson deleted successfully');
    }
}