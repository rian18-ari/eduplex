<?php

namespace Database\Factories;

use App\Models\Exam;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamFactory extends Factory
{
    protected $model = Exam::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('now', '+1 month');
        return [
            'title' => 'Ujian ' . fake()->words(2, true),
            'subject_id' => Subject::factory(),
            'teacher_id' => Teacher::factory(),
            'duration_minutes' => fake()->randomElement([60, 90, 120]),
            'start_time' => $start,
            'end_time' => (clone $start)->modify('+2 hours'),
        ];
    }
}
