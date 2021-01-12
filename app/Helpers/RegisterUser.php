<?php

namespace App\Helpers;

use App\Models\Account;
use App\Models\CurrentBalance;
use App\Models\Role;
use App\Models\User;
use App\Models\UserPreference;
use Illuminate\Database\Eloquent\Model;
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
    $user = User::create([
      'name' => $user['name'],
      'email' => $user['email'],
      'username' => $user['username'],
      'password' => $user['password'],
      'api_token' => $user['api_token']
    ]);
    $user->roles()->attach([Role::where('name','user')->first()->id]);

    //TODO: Once Early Adopter is done and over with, remove this line
    $user->roles()->attach([Role::where('name','early_adopter')->first()->id]);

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

    return User::with('accounts')->find($user->id);

  }

}
