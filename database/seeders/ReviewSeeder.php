<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use App\Models\Enrollment;
use App\Models\Course;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $enrollments = Enrollment::all();

        $comments = [
            'Excellent course! Very well structured and easy to follow.',
            'Great content, but could use more practical examples.',
            'The instructor explains everything clearly. Highly recommended!',
            'Good course overall, learned a lot of new things.',
            'Amazing! This course exceeded my expectations.',
            'Very helpful and informative. Worth every penny.',
            'Clear explanations and great examples throughout.',
            'The best course I have taken on this topic!',
            'Good pace and well organized content.',
            'Informative but a bit slow at times.',
            'Absolutely loved this course. Learned so much!',
            'Great for beginners and intermediates alike.',
            'The projects were very practical and useful.',
            'Could be better with more updated content.',
            'Instructor is knowledgeable and engaging.',
            'Highly recommend this to anyone starting out.',
            'Perfect balance of theory and practice.',
            'Some sections were confusing but overall good.',
            'Excellent value for money. Very satisfied!',
            'Well paced and comprehensive coverage of topics.',
        ];

        foreach ($enrollments as $enrollment) {
            // 70% chance of leaving a review
            if (rand(1, 10) <= 7) {
                $rating = rand(3, 5);
                
                Review::create([
                    'user_id' => $enrollment->user_id,
                    'course_id' => $enrollment->course_id,
                    'rating' => $rating,
                    'comment' => $comments[array_rand($comments)],
                ]);
            }
        }

        // Update course ratings
        $courses = Course::all();
        foreach ($courses as $course) {
            $avgRating = $course->reviews()->avg('rating');
            if ($avgRating) {
                $course->update(['rating' => round($avgRating, 2)]);
            }
        }
    }
}