<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\AccountType;

class AddAccountTypesAndNames extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    AccountType::where('name','Default')->update([ 'withdrawal_name' => 'Withdrawal', 'deposit_name' => 'Deposit', 'deposit_default' => false ]);
    AccountType::where('name','Checking')->update([ 'withdrawal_name' => 'Withdrawal', 'deposit_name' => 'Deposit', 'deposit_default' => false ]);
    AccountType::where('name','Savings')->update([ 'withdrawal_name' => 'Withdrawal', 'deposit_name' => 'Deposit', 'deposit_default' => false ]);
    AccountType::where('name','Credit')->update([ 'withdrawal_name' => 'Payment', 'deposit_name' => 'Purchase', 'deposit_default' => true ]);
  }
}
