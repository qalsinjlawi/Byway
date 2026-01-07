<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CourseChapter;
use App\Models\Course;

class CourseChapterSeeder extends Seeder
{
    public function run(): void
    {
        $courses = Course::where('status', 'published')->get();

        foreach ($courses as $course) {
            // Chapter 1
            CourseChapter::create([
                'course_id' => $course->id,
                'title' => 'Introduction to ' . $course->title,
                'description' => 'Get started with the basics and setup your development environment.',
                'order' => 1,
                'duration' => rand(60, 120),
            ]);

            // Chapter 2
            CourseChapter::create([
                'course_id' => $course->id,
                'title' => 'Core Concepts',
                'description' => 'Learn the fundamental concepts and principles.',
                'order' => 2,
                'duration' => rand(120, 180),
            ]);

            // Chapter 3
            CourseChapter::create([
                'course_id' => $course->id,
                'title' => 'Advanced Topics',
                'description' => 'Dive deeper into advanced features and techniques.',
                'order' => 3,
                'duration' => rand(150, 200),
            ]);

            // Chapter 4
            CourseChapter::create([
                'course_id' => $course->id,
                'title' => 'Practical Projects',
                'description' => 'Build real-world projects and applications.',
                'order' => 4,
                'duration' => rand(180, 240),
            ]);

            // Chapter 5
            CourseChapter::create([
                'course_id' => $course->id,
                'title' => 'Best Practices & Conclusion',
                'description' => 'Learn industry best practices and wrap up the course.',
                'order' => 5,
                'duration' => rand(90, 150),
            ]);
        }
    }
}