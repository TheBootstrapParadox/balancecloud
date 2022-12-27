<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\TransactionNote;
use App\Models\User;


class CreateAccountsAndTransactions extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      $all_users = User::all();
      foreach ($all_users as $user)
      {
        $number_of_accounts = rand(1,4);
        for ($i = 0; $i < $number_of_accounts; $i++)
        {
          $account = factory(Account::class)->make();
          $account->owner_id = $user->id;
          $account->save();

          $number_of_transactions = rand(1,26);
          for ($j = 0; $j < $number_of_transactions; $j++)
          {
            $transaction = factory(Transaction::class)->make();
            $transaction->account_id = $account->id;
            $transaction->save();

            if (rand(1,10) > 7) {
              $transaction_note = factory(TransactionNote::class)->make();
              $transaction_note->transaction_id = $transaction->id;
            }
          }
        }
      }
    }
}
