<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Student;
use App\Models\TuitionFee;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'tuition_fee_id' => TuitionFee::factory(),
            'number' => fake()->unique()->numerify('INV-####-####'),
            'amount' => fake()->numberBetween(500000, 2000000),
            'due_date' => fake()->dateTimeBetween('now', '+1 month'),
            'status' => fake()->randomElement(['Unpaid', 'Partial', 'Paid', 'Cancelled']),
            'month' => now()->format('Y-m'),
        ];
    }
}
