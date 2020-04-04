<?php

namespace App\Helpers;

use App\Model\Account;
use App\Model\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;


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

    return [
       'user' => User::with('account')->find($user->id)
    ];

  }

}
