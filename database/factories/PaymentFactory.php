<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\CarbonInterface;
use App\Models\Payment;

class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            Payment::PATIENT_ID => \App\Models\Patient::factory(),
            Payment::PAYMENT_AMOUNT => $this->faker->randomFloat(2),
            Payment::DATE => $this->faker->date(),
        ];
    }

    public function withAmount(float $amount): static
    {
        return $this->state([
            Payment::PAYMENT_AMOUNT => $amount,
        ]);
    }

    public function withDateRange(CarbonInterface $min, CarbonInterface $latest): static
    {
        return $this->state(fn () => [
            Payment::DATE => fake()->dateTimeBetween(
                $min->toDateTimeString(),
                $latest->toDateTimeString()
            )->format('Y-m-d'),
        ]);
    }
}