<?php

namespace Database\Factories;

use App\Models\SchoolParent;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolParentFactory extends Factory
{
    protected $model = SchoolParent::class;

    public function definition(): array
    {
        return [
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
        ];
    }
}
