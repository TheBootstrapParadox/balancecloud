<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Account;

class AddAccountOrder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    $accounts = User::all()->each(function($user) {
      $order = 0;
      $accounts = $user->accounts;
      if ($accounts) {
        $accounts->each(function($account) use (&$order) {
          $account->order = ++$order;
          $account->save();
        });
      }
    });
  }
}
