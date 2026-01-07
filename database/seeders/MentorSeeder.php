<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mentor;
use App\Models\User;

class MentorSeeder extends Seeder
{
    public function run(): void
    {
        $mentorUsers = User::where('role', 'mentor')->get();

        if ($mentorUsers->count() > 0) {
            Mentor::create([
                'user_id' => $mentorUsers[0]->id,
                'expertise' => 'Web Development, Laravel, PHP',
                'experience_years' => 10,
                'total_students' => 0,
                'total_courses' => 0,
                'rating' => 0,
                'status' => 'active',
            ]);

            if ($mentorUsers->count() > 1) {
                Mentor::create([
                    'user_id' => $mentorUsers[1]->id,
                    'expertise' => 'Frontend Development, React, Vue.js',
                    'experience_years' => 8,
                    'total_students' => 0,
                    'total_courses' => 0,
                    'rating' => 0,
                    'status' => 'active',
                ]);
            }

            if ($mentorUsers->count() > 2) {
                Mentor::create([
                    'user_id' => $mentorUsers[2]->id,
                    'expertise' => 'Mobile Development, Flutter, React Native',
                    'experience_years' => 6,
                    'total_students' => 0,
                    'total_courses' => 0,
                    'rating' => 0,
                    'status' => 'active',
                ]);
            }
        }
    }
}