<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(CreateRoles::class);
        // $this->call(CreateAdminUser::class);
        $this->call(MigrateTransactionNames::class);
        $this->call(AddAccountTypesAndNames::class);
        $this->call(AddAccountOrder::class);
        $this->call(WhatsNewSeeder::class);
        $this->call(SeedUserSettings::class);
    }
}
