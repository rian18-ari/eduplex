<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Schedule;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'schedule_id' => Schedule::factory(),
            'date' => fake()->date(),
            'status' => fake()->randomElement(['Hadir', 'Izin', 'Sakit', 'Alfa']),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
