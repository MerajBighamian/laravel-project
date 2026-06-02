<?php
// database/seeders/CourseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\Lesson;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $course = Course::create([
            'name' => 'دوره لاراول مقدماتی',
            'slug' => 'laravel-basics',
            'description' => 'آموزش کامل لاراول از صفر',
            'price' => 299000,
        ]);

        Lesson::create([
            'course_id' => $course->id,
            'name' => 'نصب و راه‌اندازی لاراول',
            'video_link' => 'https://example.com/video1',
            'description' => 'آموزش نصب لاراول',
            'sort' => 1,
        ]);

        Lesson::create([
            'course_id' => $course->id,
            'name' => 'آموزش Routing',
            'video_link' => 'https://example.com/video2',
            'description' => 'آموزش Route در لاراول',
            'sort' => 2,
        ]);
    }
}
