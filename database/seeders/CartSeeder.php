<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cart;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;

class CartSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::where('role', 'student')->get();
        $courses = Course::where('status', 'published')->get();

        if ($students->isEmpty() || $courses->isEmpty()) {
            return;
        }

        foreach ($students as $student) {
            // Get courses the student is NOT enrolled in
            $enrolledCourseIds = Enrollment::where('user_id', $student->id)
                ->pluck('course_id')
                ->toArray();

            $availableCourses = $courses->whereNotIn('id', $enrolledCourseIds);

            if ($availableCourses->isNotEmpty()) {
                // 50% chance of having items in cart
                if (rand(0, 1)) {
                    // Add 1-3 courses to cart
                    $randomCourses = $availableCourses->random(min(rand(1, 3), $availableCourses->count()));

                    foreach ($randomCourses as $course) {
                        Cart::create([
                            'user_id' => $student->id,
                            'course_id' => $course->id,
                        ]);
                    }
                }
            }
        }
    }
}