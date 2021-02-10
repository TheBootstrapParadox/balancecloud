<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Helpers\WithHelper;
use App\Models;

use BalanceService;

class TransactionsService {

  private $balance;

  public function __construct() {
    $this->balance = new BalanceService;
  }

  public function fetchAllTransactionsForUser(Request $request, $user_id) {
    return WithHelper::build($request->with, Models\Transaction::class)
    ->whereHas('account', function (Builder $query) use ($user_id) {
      $query->where('owner_id',$user_id);
    })
    ->get();
  }

  public function fetchTransactionForUser(Request $request, $user_id, $transaction_id) {
    return WithHelper::build($request->with, Models\Transaction::class)
    ->where('id', $transaction_id)
    ->whereHas('account', function (Builder $query) use ($user_id) {
      $query->where('owner_id',$user_id);
    })
    ->first();
  }

  public function addTransaction(Models\Transaction $transaction, Models\TransactionNote $notes) {
    $transaction_name = Models\TransactionName::firstOrCreate([
      'name' => $transaction->name,
      'user_id' => $transaction->account()->first()->owner_id
    ]);
    $transaction->transaction_name_id = $transaction_name->id;
    $transaction->save();
    if ($notes && $notes['note']) {
      $note = Models\TransactionNote::create(
        [
          'transaction_id' => $transaction->id,
          'note' => $notes['note']
        ]
      );
    }
    $this->balance->updateBalanceWithTransaction($transaction);
    return $transaction;
  }

  public function updateTransaction(Models\Transaction $transaction, $updated_transaction) {
    if (array_key_exists('notes', $updated_transaction)) {
      $notes = $updated_transaction['notes'];
      $notes['transaction_id'] = $updated_transaction['id'];
      unset($updated_transaction['notes']);
      $note = Models\TransactionNote::firstOrCreate(
        [
          'transaction_id' => $transaction->id
        ]
      );
      $note->note = $notes['note'];
      $note->save();
    }
    $transaction_name = Models\TransactionName::firstOrCreate([
      'name' => $updated_transaction['name'],
      'user_id' => $transaction->account()->first()->owner_id
    ]);
    $updated_transaction['transaction_name_id'] = $transaction_name->id;
    $updated_transaction['transaction_date'] = date('Y-m-d H:i:s',strtotime($updated_transaction['transaction_date']));
    $old_transaction_amount = $transaction->amount;
    $transaction->update($updated_transaction);
    $this->balance->updateBalanceWithTransaction($transaction, $old_transaction_amount);
    return $transaction;
  }

  public function createOrUpdateTransactionNote($note) {

  }

  public function deleteTransaction(Models\Transaction $transaction) {
    $account_id = $transaction->account_id;
    $transaction->delete();
    $this->balance->updateBalanceForAccount($account_id);
    return true;
  }
}
