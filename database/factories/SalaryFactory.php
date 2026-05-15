<?php

namespace Database\Factories;

use App\Models\Salary;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class SalaryFactory extends Factory
{
    protected $model = Salary::class;

    public function definition(): array
    {
        return [
            'salaryable_id' => Teacher::factory(),
            'salaryable_type' => Teacher::class,
            'basic_salary' => fake()->numberBetween(3000000, 7000000),
            'allowance' => fake()->numberBetween(500000, 2000000),
        ];
    }
}
