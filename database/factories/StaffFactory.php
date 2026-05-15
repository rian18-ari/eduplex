<?php

namespace Database\Factories;

use App\Models\Staff;
use Illuminate\Database\Eloquent\Factories\Factory;

class StaffFactory extends Factory
{
    protected $model = Staff::class;

    public function definition(): array
    {
        return [
            'employee_id' => fake()->unique()->numerify('STF####'),
            'department' => fake()->randomElement(['Administrasi', 'Kebersihan', 'Keamanan', 'IT Support']),
        ];
    }
}
