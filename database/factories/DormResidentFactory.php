<?php

namespace Database\Factories;

use App\Models\DormResident;
use App\Models\DormRoom;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

class DormResidentFactory extends Factory
{
    protected $model = DormResident::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'dorm_room_id' => DormRoom::factory(),
            'joined_at' => fake()->date(),
        ];
    }
}
