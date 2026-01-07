<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Enrollment;
use App\Models\User;
use App\Models\Course;

class EnrollmentSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $courses = Course::where('status', 'published')->get();

        if ($students->isEmpty() || $courses->isEmpty()) {
            return;
        }

        foreach ($students as $student) {
            // Each student enrolls in 2-5 random courses
            $randomCourses = $courses->random(rand(2, 5));

            foreach ($randomCourses as $course) {
                Enrollment::create([
                    'user_id' => $student->id,
                    'course_id' => $course->id,
                    'enrolled_at' => now()->subDays(rand(1, 60)),
                    'completed_at' => rand(0, 1) ? now()->subDays(rand(1, 30)) : null,
                ]);

                // Increment students count
                $course->increment('students_count');
            }
        }
    }
}