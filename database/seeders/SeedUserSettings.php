<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserPreference;
use App\Models\User;

class SeedUserSettings extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        User::all()->each(function($user) {
            $pref = UserPreference::firstOrNew([
                'user_id' => $user->id,
                'key' => 'currency'
            ]);
            if (!$pref->value) {
                $pref->value = '$';
                $pref->save();
            }
        });
    }
}
