<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student; // Khai báo model Student
use App\Models\Course;  // Khai báo model Course

class StudentCourseSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo 3 môn học
        $courses = Course::factory()->count(3)->create();

        // Tạo 10 sinh viên và gán ngẫu nhiên 1-3 môn học cho mỗi sinh viên
        Student::factory()->count(10)->create()->each(function ($student) use ($courses) {
            $student->courses()->attach(
                $courses->random(rand(1, 3))->pluck('id')->toArray()
            );
        });
    }
}