<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Transaction;
use App\Models\TransactionName;

class MigrateTransactionNames extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    $transactions = Transaction::with('account.owner')->get();

    $transactions->each(function($item) {
      if ($item->account) {
        $owner = $item->account->owner;
        if ($owner) {
          $name = TransactionName::firstOrCreate([
            'name' => $item->name,
            'user_id' => $owner->id
          ]);
  
          $item->transaction_name_id = $name->id;
          $item->save();
        }
      }
    });
  }
}
