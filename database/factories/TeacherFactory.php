<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    protected $model = Teacher::class;

    public function definition(): array
    {
        return [
            'nip' => fake()->unique()->numerify('##################'),
            'specialization' => fake()->randomElement(['Mathematics', 'Science', 'English', 'History', 'Art', 'Physical Education']),
            'address' => fake()->address(),
        ];
    }
}
