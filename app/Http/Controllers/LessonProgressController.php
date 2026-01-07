<?php

namespace App\Http\Controllers;

use App\Models\LessonProgress;
use App\Models\CourseLesson;
use Illuminate\Http\Request;

class LessonProgressController extends Controller
{
    public function index()
    {
        $progress = LessonProgress::with(['lesson.chapter.course', 'user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(20);
        
        return view('progress.index', compact('progress'));
    }

    public function show(LessonProgress $progress)
    {
        $progress->load(['lesson.chapter.course', 'user']);
        
        return view('progress.show', compact('progress'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'lesson_id' => 'required|exists:course_lessons,id',
            'completed' => 'boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['completed'] = $request->has('completed');
        
        if ($validated['completed']) {
            $validated['completed_at'] = now();
        }

        $progress = LessonProgress::updateOrCreate(
            [
                'user_id' => $validated['user_id'],
                'lesson_id' => $validated['lesson_id']
            ],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Progress updated successfully',
            'data' => $progress
        ]);
    }

    public function update(Request $request, LessonProgress $progress)
    {
        $validated = $request->validate([
            'completed' => 'boolean',
        ]);

        $validated['completed'] = $request->has('completed');
        
        if ($validated['completed']) {
            $validated['completed_at'] = now();
        } else {
            $validated['completed_at'] = null;
        }

        $progress->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Progress updated successfully',
            'data' => $progress
        ]);
    }

    public function destroy(LessonProgress $progress)
    {
        $progress->delete();
        
        return redirect()->route('progress.index')->with('success', 'Progress deleted successfully');
    }
}