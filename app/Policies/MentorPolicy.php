<?php

namespace App\Policies;

use App\Models\Mentor;
use App\Models\User;

class MentorPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Mentor $mentor): bool
    {
        // Own mentor profile or anyone can view active mentors
        if ($mentor->status === 'active') {
            return true;
        }

        return $user->role === 'mentor' && $user->mentor && $user->mentor->id === $mentor->id;
    }

    public function create(User $user): bool
    {
        return $user->role === 'mentor' && $user->mentor === null;
    }

    public function update(User $user, Mentor $mentor): bool
    {
        return $user->role === 'mentor' 
            && $user->mentor 
            && $user->mentor->id === $mentor->id;
    }

    public function delete(User $user, Mentor $mentor): bool
    {
        return $user->role === 'mentor' 
            && $user->mentor 
            && $user->mentor->id === $mentor->id;
    }

    public function restore(User $user, Mentor $mentor): bool
    {
        return $user->role === 'mentor' 
            && $user->mentor 
            && $user->mentor->id === $mentor->id;
    }

    public function forceDelete(User $user, Mentor $mentor): bool
    {
        return false;
    }
}