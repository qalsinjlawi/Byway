<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Mentor;
use App\Models\Category;
use Illuminate\Support\Str;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $mentors = Mentor::all();
        $categories = Category::all();

        if ($mentors->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $courses = [
            [
                'title' => 'Complete Laravel Bootcamp',
                'description' => 'Master Laravel from basics to advanced. Build real-world applications with Laravel 11.',
                'price' => 99.99,
                'discount_price' => 79.99,
                'level' => 'intermediate',
                'duration' => 40,
                'status' => 'published',
            ],
            [
                'title' => 'React JS Complete Guide',
                'description' => 'Learn React from scratch. Build modern web applications with hooks and context.',
                'price' => 89.99,
                'discount_price' => 69.99,
                'level' => 'beginner',
                'duration' => 35,
                'status' => 'published',
            ],
            [
                'title' => 'Flutter Mobile Development',
                'description' => 'Create beautiful mobile apps for iOS and Android using Flutter and Dart.',
                'price' => 109.99,
                'discount_price' => 89.99,
                'level' => 'intermediate',
                'duration' => 45,
                'status' => 'published',
            ],
            [
                'title' => 'Advanced PHP Programming',
                'description' => 'Deep dive into PHP. Learn OOP, design patterns, and best practices.',
                'price' => 79.99,
                'discount_price' => 59.99,
                'level' => 'advanced',
                'duration' => 30,
                'status' => 'published',
            ],
            [
                'title' => 'Vue.js Mastery',
                'description' => 'Master Vue.js 3 with Composition API. Build scalable applications.',
                'price' => 84.99,
                'discount_price' => 64.99,
                'level' => 'intermediate',
                'duration' => 32,
                'status' => 'published',
            ],
            [
                'title' => 'MySQL Database Design',
                'description' => 'Learn database design, optimization, and advanced SQL queries.',
                'price' => 69.99,
                'discount_price' => 49.99,
                'level' => 'beginner',
                'duration' => 25,
                'status' => 'published',
            ],
            [
                'title' => 'RESTful API Development',
                'description' => 'Build secure and scalable APIs with Laravel and best practices.',
                'price' => 94.99,
                'discount_price' => 74.99,
                'level' => 'intermediate',
                'duration' => 28,
                'status' => 'published',
            ],
            [
                'title' => 'JavaScript ES6+ Complete Course',
                'description' => 'Modern JavaScript from basics to advanced concepts.',
                'price' => 74.99,
                'discount_price' => 54.99,
                'level' => 'beginner',
                'duration' => 30,
                'status' => 'published',
            ],
            [
                'title' => 'Docker & Kubernetes',
                'description' => 'Master containerization and orchestration for modern applications.',
                'price' => 119.99,
                'discount_price' => 99.99,
                'level' => 'advanced',
                'duration' => 38,
                'status' => 'published',
            ],
            [
                'title' => 'UI/UX Design Fundamentals',
                'description' => 'Learn design principles, prototyping, and user research.',
                'price' => 89.99,
                'discount_price' => 69.99,
                'level' => 'beginner',
                'duration' => 26,
                'status' => 'published',
            ],
            [
                'title' => 'Python for Beginners',
                'description' => 'Start your programming journey with Python.',
                'price' => 64.99,
                'discount_price' => 44.99,
                'level' => 'beginner',
                'duration' => 22,
                'status' => 'draft',
            ],
            [
                'title' => 'Node.js Backend Development',
                'description' => 'Build scalable backend applications with Node.js and Express.',
                'price' => 99.99,
                'discount_price' => 79.99,
                'level' => 'intermediate',
                'duration' => 36,
                'status' => 'published',
            ],
        ];

        foreach ($courses as $courseData) {
            Course::create([
                'title' => $courseData['title'],
                'slug' => Str::slug($courseData['title']),
                'description' => $courseData['description'],
                'price' => $courseData['price'],
                'discount_price' => $courseData['discount_price'],
                'mentor_id' => $mentors->random()->id,
                'category_id' => $categories->random()->id,
                'level' => $courseData['level'],
                'duration' => $courseData['duration'],
                'students_count' => 0,
                'rating' => 0,
                'status' => $courseData['status'],
            ]);
        }
    }
}