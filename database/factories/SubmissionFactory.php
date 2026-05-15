<?php

namespace Database\Factories;

use App\Models\Submission;
use App\Models\Assignment;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubmissionFactory extends Factory
{
    protected $model = Submission::class;

    public function definition(): array
    {
        return [
            'assignment_id' => Assignment::factory(),
            'student_id' => Student::factory(),
            'file_path' => 'submissions/' . fake()->word() . '.pdf',
            'submitted_at' => fake()->dateTime(),
            'grade' => fake()->optional()->randomFloat(2, 0, 100),
            'feedback' => fake()->optional()->sentence(),
        ];
    }
}
