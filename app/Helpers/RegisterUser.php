<?php

namespace App\Helpers;

use App\Models\Account;
use App\Models\CurrentBalance;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegisterUser
{
  /**
   * create
   * Creates user and all associated other things
   * @param Array $user
   * @returns Array
   */
  public static function create(Array $user) {
    $user['password'] = bcrypt($user['password']);
    $user['api_token'] = Str::random(60);
    $user = User::create($user);
    $user->roles()->attach([Role::where('name','user')->first()->id]);

    //TODO: Once Early Adopter is done and over with, remove this line
    if (User::count() < 100) {
      $user->roles()->attach([Role::where('name','early_adopter')->first()->id]);
    }

    $account_name = isset($user['account_name']) ? $user['account_name'] : 'Main';
    $account = Account::create([
      'owner_id' => $user->id,
      'name' => $account_name
    ]);
    CurrentBalance::create([
      'account_id' => $account->id,
      'amount' => 0
    ]);
    UserPreference::create([
      'user_id' => $user->id,
      'key' => 'currency',
      'value' => '$'
    ]);

    $new_user = User::with('accounts')->find($user->id);

    event(new Registered($new_user));
    return $new_user;
  }
}
