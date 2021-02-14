<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\ContactUs;
use Faker\Generator as Faker;

$factory->define(ContactUs::class, function (Faker $faker) {
    return [
      'user_id' => '7b2532e0-8cc6-11ea-8fa5-636079eefc66',
      'name' => $faker->name,
      'email' => $faker->unique()->safeEmail,
      'subject' => $faker->words(3, true),
      'message' => $faker->paragraphs(2, true)
    ];
});
