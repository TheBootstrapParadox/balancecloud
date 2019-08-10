<?php

use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;

use Illuminate\Database\Seeder;

class CreateAdminUser extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::firstOrCreate([
          'name'           => 'admin jackson',
          'email'          => 'me@jasonvertucio.com',
        ]);

        if (!$user->password) {
          $user->password = bcrypt('mycatisgrowlingatyou');
          $user->remember_token = str_random(60);
          $user->api_token = str_random(60);
          $user->save();
        }

        $user->roles()->attach([
          Role::where('name','admin')->first()->id,
          Role::where('name','user')->first()->id
        ]);
    }
}
