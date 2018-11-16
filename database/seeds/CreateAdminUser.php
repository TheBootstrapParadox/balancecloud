<?php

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
          $user->role = UserRole::where('name','admin')->id();
          $user->save();
        }
    }
}
