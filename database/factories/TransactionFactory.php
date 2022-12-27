<?php

namespace Database\Factories;
 
use Illuminate\Database\Eloquent\Factories\Factory;
 
class TransactionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'type' => rand(1,10) < 4 ? 'deposit' : 'withdrawal',
            'transaction_date' => $this->faker->dateTime,
            'name' => $this->faker->words($this->faker->randomDigit, true),
            'amount' => $this->faker->randomFloat(2, 0, 3000),
            'cleared' => rand(1,10) < 3,
        ];
    }
}