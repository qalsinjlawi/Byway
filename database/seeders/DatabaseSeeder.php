<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            MentorSeeder::class,
            CategorySeeder::class,
            CourseSeeder::class,
            CourseChapterSeeder::class,
            CourseLessonSeeder::class,
            EnrollmentSeeder::class,
            ReviewSeeder::class,
            OrderSeeder::class,
            CartSeeder::class,
        ]);
    }
}