<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\AcademicYear;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    protected $model = SchoolClass::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['10', '11', '12']) . '-' . fake()->randomElement(['IPA', 'IPS']) . '-' . fake()->numberBetween(1, 5),
            'academic_year_id' => AcademicYear::factory(),
            'teacher_id' => Teacher::factory(),
        ];
    }
}
