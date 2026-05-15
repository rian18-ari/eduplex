<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'amount' => fake()->numberBetween(100000, 1000000),
            'payment_date' => fake()->date(),
            'payment_method' => fake()->randomElement(['Transfer Bank', 'Tunai', 'E-Wallet']),
        ];
    }
}
