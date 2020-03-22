<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Helpers\WithHelper;
use App\Models;
use App\Services\BalanceService;


class TransactionsService {

  static function fetchAllTransactionsForUser(Request $request, $user_id) {
    return WithHelper::build($request->with, Models\Transaction::class)
    ->whereHas('accounts', function (Builder $query) use ($user_id) {
      $query->where('owner_id',$user_id);
    })
    ->get();
  }

  static function fetchTransactionForUser(Request $request, $user_id, $transaction_id) {
    return WithHelper::build($request->with, Models\Transaction::class)
    ->where('id', $transaction_id)
    ->whereHas('accounts', function (Builder $query) use ($user_id) {
      $query->where('owner_id',$user_id);
    })
    ->first();
  }

  static function addTransaction(Models\Transaction $transaction) {
    $transaction->save();
    // if (isset($notes)) {
    //   $note = Models\TransactionNote::create(
    //     [
    //       'transaction_id' => $transaction->id,
    //       'note' => $notes['note']
    //     ]
    //   );
    // }
    BalanceService::updateBalanceForAccount($transaction->account_id);
    return $transaction;
  }

  static function updateTransaction(Models\Transaction $transaction, $updated_transaction) {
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
    BalanceService::updateBalanceForAccount($transaction->account_id);
    return $transaction;
  }

  static function createOrUpdateTransactionNote($note) {

  }
}
