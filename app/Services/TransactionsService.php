<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Helpers\WithHelper;
use App\Models;
use BalanceService;


class TransactionsService {

  public function fetchAllTransactionsForUser(Request $request, $user_id) {
    return WithHelper::build($request->with, Models\Transaction::class)
    ->whereHas('accounts', function (Builder $query) use ($user_id) {
      $query->where('owner_id',$user_id);
    })
    ->get();
  }

  public function fetchTransactionForUser(Request $request, $user_id, $transaction_id) {
    return WithHelper::build($request->with, Models\Transaction::class)
    ->where('id', $transaction_id)
    ->whereHas('accounts', function (Builder $query) use ($user_id) {
      $query->where('owner_id',$user_id);
    })
    ->first();
  }

  public function addTransaction(Models\Transaction $transaction, BalanceService $balance_service) {
    $transaction->save();
    // if (isset($notes)) {
    //   $note = Models\TransactionNote::create(
    //     [
    //       'transaction_id' => $transaction->id,
    //       'note' => $notes['note']
    //     ]
    //   );
    // }
    $balance_service->updateBalanceForAccount($transaction->account_id);
    return $transaction;
  }

  public function updateTransaction(Models\Transaction $transaction, , BalanceService $balance_service, $updated_transaction) {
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
    $updated_transaction['transaction_date'] = date('Y-m-d H:i:s',strtotime($updated_transaction['transaction_date']));
    $transaction->update($updated_transaction);
    $balance_service->updateBalanceForAccount($transaction->account_id);
    return $transaction;
  }

  public function createOrUpdateTransactionNote($note) {

  }
}
