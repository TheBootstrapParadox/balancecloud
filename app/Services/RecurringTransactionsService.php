<?php

namespace App\Services;

use App\Helpers\WithHelper;
use App\Models\RecurringTransaction;
use App\Models\Transaction;
use App\Models\TransactionName;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class RecurringTransactionsService implements IRecurringTransactionsService {

  public function fetchRecurringTransactions() {
    return RecurringTransaction
      ::with('account.owner')
      ->with('transactionName')
      ->get();
  }

  public function fetchRecurringTransactionsForUser($user_id) {
    $builder = RecurringTransaction::whereHas('account', function (Builder $query) use ($user_id) {
        $query->where('owner_id',$user_id);
      })
      ->orderBy('transaction_date','DESC');
    
    return $builder->get();
      
    $transaction_builder->get();
  }

  public function fetchRecurringTransactionForUser($recurring_transaction_id, $user_id) {
    return RecurringTransaction::
      where('id', $recurring_transaction_id)
      ->whereHas('account', function (Builder $query) use ($user_id) {
        $query->where('owner_id',$user_id);
      })
      ->first();
  }

  public function addRecurringTransaction(RecurringTransaction $recurring_transaction) {
    $transaction_name = TransactionName::firstOrCreate([
      'name' => $transaction->name,
      'user_id' => $transaction->account()->first()->owner_id
    ]);
    $transaction_name->touch();
    $transaction->transaction_name_id = $transaction_name->id;
    $recurring_transaction->save();
    return $recurring_transaction;
  }

  public function updateRecurringTransaction(RecurringTransaction $recurring_transaction, $updated_recurring_transaction) {
    $this->deleteRecurringTransaction($recurring_transaction);
    return $this->addRecurringTransaction(new RecurringTransaction($updated_recurring_transaction));
  }

  public function deleteRecurringTransaction(RecurringTransaction $recurring_transaction) {
    $account_id = $recurring_transaction->account_id;
    $recurring_transaction->delete();
    return true;
  }
}
