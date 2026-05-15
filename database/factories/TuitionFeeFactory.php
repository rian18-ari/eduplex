<?php

namespace Database\Factories;

use App\Models\TuitionFee;
use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class TuitionFeeFactory extends Factory
{
    protected $model = TuitionFee::class;

    public function definition(): array
    {
        return [
            'name' => 'SPP ' . fake()->word(),
            'amount' => fake()->numberBetween(100000, 1000000),
            'academic_year_id' => AcademicYear::factory(),
        ];
    }
}
