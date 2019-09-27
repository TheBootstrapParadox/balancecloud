<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\Transaction;
use Faker\Generator as Faker;

$factory->define(Transaction::class, function (Faker $faker) {
    return [
        'type' => rand(1,10) < 4 ? 'deposit' : 'withdrawal',
        'transaction_date' => $faker->dateTime,
        'name' => $faker->words($faker->randomDigit, true),
        'amount' => $faker->randomFloat(2, 0, 3000),
        'cleared' => rand(1,10) < 3,
    ];
});
