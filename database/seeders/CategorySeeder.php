<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'description' => 'Learn to build modern websites and web applications',
            ],
            [
                'name' => 'Mobile Development',
                'description' => 'Create mobile apps for iOS and Android',
            ],
            [
                'name' => 'Frontend Development',
                'description' => 'Master HTML, CSS, JavaScript and modern frameworks',
            ],
            [
                'name' => 'Backend Development',
                'description' => 'Build robust server-side applications and APIs',
            ],
            [
                'name' => 'Database Design',
                'description' => 'Learn SQL, NoSQL and database management',
            ],
            [
                'name' => 'UI/UX Design',
                'description' => 'Design beautiful and user-friendly interfaces',
            ],
            [
                'name' => 'DevOps',
                'description' => 'Learn deployment, CI/CD and cloud infrastructure',
            ],
            [
                'name' => 'Data Science',
                'description' => 'Analyze data and build machine learning models',
            ],
            [
                'name' => 'Cybersecurity',
                'description' => 'Protect systems and networks from cyber threats',
            ],
            [
                'name' => 'Game Development',
                'description' => 'Create engaging games for multiple platforms',
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
            ]);
        }
    }
}