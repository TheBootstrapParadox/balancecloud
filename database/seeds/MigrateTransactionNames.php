<?php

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
      $name = TransactionName::firstOrCreate([
        'name' => $item->name,
        'user_id' => $item->account->owner->id
      ]);

      $item->transaction_name_id = $name->id;
      $item->save();
    });
  }
}
