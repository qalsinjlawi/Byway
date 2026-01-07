<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin/Mentor Users
        User::create([
            'name' => 'Ahmed Hassan',
            'email' => 'ahmed@mentor.com',
            'password' => Hash::make('password'),
            'role' => 'mentor',
            'phone' => '+962791234567',
            'bio' => 'Experienced web developer with 10+ years in Laravel and PHP',
        ]);

        User::create([
            'name' => 'Sara Ali',
            'email' => 'sara@mentor.com',
            'password' => Hash::make('password'),
            'role' => 'mentor',
            'phone' => '+962791234568',
            'bio' => 'Frontend expert specializing in React and Vue.js',
        ]);

        User::create([
            'name' => 'Omar Ibrahim',
            'email' => 'omar@mentor.com',
            'password' => Hash::make('password'),
            'role' => 'mentor',
            'phone' => '+962791234569',
            'bio' => 'Mobile app developer with focus on Flutter and React Native',
        ]);

        // Student Users
        User::create([
            'name' => 'Mohammed Khaled',
            'email' => 'mohammed@student.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'phone' => '+962791234570',
        ]);

        User::create([
            'name' => 'Fatima Nour',
            'email' => 'fatima@student.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'phone' => '+962791234571',
        ]);

        User::create([
            'name' => 'Youssef Ahmad',
            'email' => 'youssef@student.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'phone' => '+962791234572',
        ]);

        User::create([
            'name' => 'Layla Salem',
            'email' => 'layla@student.com',
            'password' => Hash::make('password'),
            'role' => 'student',
            'phone' => '+962791234573',
        ]);

        // Additional Students
        for ($i = 1; $i <= 20; $i++) {
            User::create([
                'name' => 'Student ' . $i,
                'email' => 'student' . $i . '@test.com',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => '+96279' . rand(1000000, 9999999),
            ]);
        }
    }
}