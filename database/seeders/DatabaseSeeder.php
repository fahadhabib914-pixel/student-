<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Fahad Admin',
            'email' => 'admin@tsdev.com',
            'password' => Hash::make('password123'),
        ]);
        UserRole::create([
            'user_id' => $admin->id,
            'name' => 'Admin',
            'slug' => 'admin',
            'is_active' => true,
        ]);

        $teacher = User::create([
            'name' => 'Sir Usman (Teacher)',
            'email' => 'teacher@tsdev.com',
            'password' => Hash::make('password123'),
        ]);
        UserRole::create([
            'user_id' => $teacher->id,
            'name' => 'Teacher',
            'slug' => 'teacher',
            'is_active' => true,
        ]);

        $studentUser = User::create([
            'name' => 'Ali Student',
            'email' => 'user@tsdev.com',
            'password' => Hash::make('password123'),
        ]);
        UserRole::create([
            'user_id' => $studentUser->id,
            'name' => 'Student',
            'slug' => 'student',
            'is_active' => true,
        ]);

        $records = [
            ['Ayesha Khan', 'Full-Stack Laravel Development'],
            ['Bilal Ahmed', 'Bootstrap 5 & UI Design'],
            ['Zainab Fatima', 'MySQL & Eloquent ORM'],
            ['Hamza Tariq', 'Laravel Auth & Middleware'],
            ['Mahnoor Malik', 'Full-Stack Laravel Development'],
            ['Usama Raza', 'Core PHP & REST APIs'],
            ['Hira Siddiqui', 'Bootstrap 5 & UI Design'],
            ['Daniyal Sheikh', 'MySQL & Eloquent ORM'],
            ['Sana Javed', 'Full-Stack Laravel Development'],
            ['Talha Mahmood', 'Laravel Auth & Middleware'],
            ['Eman Zahra', 'Bootstrap 5 & UI Design'],
            ['Omer Farooq', 'Core PHP & REST APIs'],
        ];

        foreach ($records as $index => [$name, $course]) {
            $num = $index + 1;
            Student::create([
                'name' => $name,
                'email' => strtolower(str_replace(' ', '.', $name)) . '@tsdev.edu.pk',
                'phone' => '0300-' . rand(1000000, 9999999),
                'course' => $course,
                'address' => "House #{$num}, Sector G-{$num}, Islamabad",
                'status' => $num % 4 === 0 ? 'inactive' : 'active',
                'created_at' => now()->subDays(12 - $index),
            ]);
        }
    }
}