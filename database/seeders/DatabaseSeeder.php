<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// use Database\Seeders\CreateRoles;
// use Database\Seeders\MigrateTransactionNames;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            CreateRoles::class,
            CreateAdminUser::class,
            MigrateTransactionNames::class,
            AddAccountTypesAndNames::class,
            AddAccountOrder::class,
            WhatsNewSeeder::class,
            SeedUserSettings::class,
        ]);
    }
}
