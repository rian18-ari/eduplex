<?php

namespace Database\Factories;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class GradeFactory extends Factory
{
    protected $model = Grade::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'subject_id' => Subject::factory(),
            'academic_year_id' => AcademicYear::factory(),
            'type' => fake()->randomElement(['Tugas', 'UH', 'UTS', 'UAS']),
            'score' => fake()->randomFloat(2, 60, 100),
            'comments' => fake()->sentence(),
        ];
    }
}
