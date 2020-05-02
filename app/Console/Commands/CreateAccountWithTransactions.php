<?php

namespace App\Console\Commands;

use App\Models\Account;
use App\Models\Transaction;
use App\Models\TransactionNote;
use App\Models\User;
use Illuminate\Console\Command;

class CreateAccountWithTransactions extends Command
{
  /**
  * The name and signature of the console command.
  *
  * @var string
  */
  protected $signature = "balance:create-account {email : User EMAIL is expected}";

  /**
  * The console command description.
  *
  * @var string
  */
  protected $description = "Adds a new Account to a user";

  /**
  * Create a new command instance.
  *
  * @return void
  */
  public function __construct()
  {
    parent::__construct();
  }

  /**
  * Execute the console command.
  *
  * @return mixed
  */
  public function handle()
  {
    $user = User::where('email',$this->argument('email'))->first();
    if ($user) {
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
          $transaction_note->save();
        }
      }
    } else {
      $this->error($this->argument('email') . ' not found');
    }
  }
}
