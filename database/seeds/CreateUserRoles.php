<?php

use Illuminate\Database\Seeder;
use App\Models\UserRole;


class CreateUserRoles extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        UserRole::firstOrCreate(['name' => 'user']);
        UserRole::firstOrCreate(['name' => 'editor']);
        UserRole::firstOrCreate(['name' => 'adamin']);
    }
}
