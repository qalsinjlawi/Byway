<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CourseLesson;
use App\Models\CourseChapter;

class CourseLessonSeeder extends Seeder
{
    public function run(): void
    {
        $chapters = CourseChapter::all();

        foreach ($chapters as $chapter) {
            // Lesson 1
            CourseLesson::create([
                'chapter_id' => $chapter->id,
                'title' => 'Introduction to ' . $chapter->title,
                'content' => 'In this lesson, you will learn the basics of ' . $chapter->title . '. We will cover the fundamental concepts and provide you with a solid foundation.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'order' => 1,
                'duration' => rand(10, 20),
                'is_free' => $chapter->order == 1,
            ]);

            // Lesson 2
            CourseLesson::create([
                'chapter_id' => $chapter->id,
                'title' => 'Understanding Key Concepts',
                'content' => 'This lesson explores the key concepts in detail. You will learn how to apply these concepts in real-world scenarios.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'order' => 2,
                'duration' => rand(15, 25),
                'is_free' => false,
            ]);

            // Lesson 3
            CourseLesson::create([
                'chapter_id' => $chapter->id,
                'title' => 'Practical Examples',
                'content' => 'Learn through hands-on examples. We will walk through several practical examples to reinforce your understanding.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'order' => 3,
                'duration' => rand(20, 30),
                'is_free' => false,
            ]);

            // Lesson 4
            CourseLesson::create([
                'chapter_id' => $chapter->id,
                'title' => 'Advanced Techniques',
                'content' => 'Dive into advanced techniques and optimization strategies. This lesson will help you master the topic.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'order' => 4,
                'duration' => rand(25, 35),
                'is_free' => false,
            ]);

            // Lesson 5
            CourseLesson::create([
                'chapter_id' => $chapter->id,
                'title' => 'Summary and Next Steps',
                'content' => 'Recap what you have learned in this chapter and prepare for the next one.',
                'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'order' => 5,
                'duration' => rand(10, 15),
                'is_free' => false,
            ]);
        }
    }
}