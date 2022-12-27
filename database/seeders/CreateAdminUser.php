<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Role;
use App\Models\User;
use App\Models\UserRole;

use Illuminate\Support\Str;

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
          'username'       => 'admin',
          'email'          => 'me@jasonvertucio.com',
        ]);

        if (!$user->password) {
          $user->password = bcrypt(Str::random(40));
          $user->remember_token = Str::random(60);
          $user->api_token = Str::random(60);
          $user->save();
        }

        $user->roles()->attach([
          Role::where('name','admin')->first()->id,
          Role::where('name','user')->first()->id
        ]);
    }
}
