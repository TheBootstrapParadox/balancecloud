<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Helpers\WithHelper;
use App\Models;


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
    $all_account_transactions = Models\Transaction::where('account_id',$transaction->account_id)->get();

    $current_balance = Models\CurrentBalance::firstOrCreate([
      'account_id' => $transaction->account_id,
    ]);
    if (!$current_balance->amount) {
      $current_balance->amount = 0;
    }

    if ($transaction->type == "deposit") {
      $current_balance->amount += $transaction->amount;
    } else {
      $current_balance->amount -= $transaction->amount;
    }
    $current_balance->save();
    return $transaction;
  }

  static function updateTransaction(Models\Transaction $transaction) {
    $transaction->save();
    $all_account_transactions = Models\Transaction::where('account_id',$transaction->account_id)->get();

    $current_balance = Models\CurrentBalance::firstOrCreate([
      'account_id' => $transaction->account_id,
    ]);

    $current_balance->amount = $all_account_transactions->sum(function ($transaction) {
      if ($transaction->type == "deposit") {
        return $transaction->amount;
      } else {
        return -$transaction->amount;
      }
    });
    $current_balance->save();
    return $transaction;
  }
}
