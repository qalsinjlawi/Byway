<?php

namespace App\Http\Controllers;

use App\Models\Mentor;

class MentorController extends Controller
{
    public function index()
    {
        $mentors = Mentor::with('user')
            ->where('status', 'active')
            ->withCount('courses')
            ->orderByDesc('rating')
            ->orderByDesc('total_students')
            ->paginate(12);
        
        return view('mentors.index', compact('mentors'));
    }

    public function show(Mentor $mentor)
    {
        if ($mentor->status !== 'active') {
            abort(404);
        }

        $mentor->load(['user', 'courses' => function($query) {
            $query->where('status', 'published')->with('category');
        }]);
        
        return view('mentors.show', compact('mentor'));
    }
}