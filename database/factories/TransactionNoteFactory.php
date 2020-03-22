<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Models\TransactionNote;
use Faker\Generator as Faker;

$factory->define(TransactionNote::class, function (Faker $faker) {
    return [
        'note' => $faker->paragraph(3, true)
    ];
});
