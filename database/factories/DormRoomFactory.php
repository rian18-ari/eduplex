<?php

namespace Database\Factories;

use App\Models\DormRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

class DormRoomFactory extends Factory
{
    protected $model = DormRoom::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->numerify('Room-###'),
            'capacity' => fake()->numberBetween(2, 6),
            'gender_target' => fake()->randomElement(['L', 'P']),
        ];
    }
}
