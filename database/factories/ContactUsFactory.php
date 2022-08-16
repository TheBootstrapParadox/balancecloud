<?php

namespace Database\Factories;
 
use Illuminate\Database\Eloquent\Factories\Factory;
 
class ContactUsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
      return [
        'user_id' => '7b2532e0-8cc6-11ea-8fa5-636079eefc66',
        'name' => $this->faker->name,
        'email' => $this->faker->unique()->safeEmail,
        'subject' => $this->faker->words(3, true),
        'message' => $this->faker->paragraphs(2, true)
      ];
    }
}