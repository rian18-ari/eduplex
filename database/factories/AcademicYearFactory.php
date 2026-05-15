<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicYearFactory extends Factory
{
    protected $model = AcademicYear::class;

    public function definition(): array
    {
        $year = fake()->numberBetween(2000, 2099);
        return [
            'name' => $year . '/' . ($year + 1),
            'is_active' => false,
        ];
    }
}
