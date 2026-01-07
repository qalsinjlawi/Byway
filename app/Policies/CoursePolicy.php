<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\User;

class CoursePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Course $course): bool
    {
        // Mentor can view their own courses
        if ($user->role === 'mentor' && $user->mentor && $course->mentor_id === $user->mentor->id) {
            return true;
        }

        // Students can view published courses
        if ($course->status === 'published') {
            return true;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->role === 'mentor' && $user->mentor !== null;
    }

    public function update(User $user, Course $course): bool
    {
        return $user->role === 'mentor' 
            && $user->mentor 
            && $course->mentor_id === $user->mentor->id;
    }

    public function delete(User $user, Course $course): bool
    {
        return $user->role === 'mentor' 
            && $user->mentor 
            && $course->mentor_id === $user->mentor->id;
    }

    public function restore(User $user, Course $course): bool
    {
        return $user->role === 'mentor' 
            && $user->mentor 
            && $course->mentor_id === $user->mentor->id;
    }

    public function forceDelete(User $user, Course $course): bool
    {
        return false;
    }
}