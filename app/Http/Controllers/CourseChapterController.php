<?php

namespace App\Http\Controllers;

use App\Models\CourseChapter;

class CourseChapterController extends Controller
{
    public function show(CourseChapter $chapter)
    {
        // Only show if course is published
        if ($chapter->course->status !== 'published') {
            abort(404);
        }

        $chapter->load(['course', 'lessons' => function($query) {
            $query->orderBy('order');
        }]);
        
        return view('chapters.show', compact('chapter'));
    }
}