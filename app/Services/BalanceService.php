<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Helpers\WithHelper;
use App\Models;


class BalanceService {

  public function updateBalanceForAccount($account_id) {
    $all_account_transactions = Models\Transaction::where('account_id',$account_id)->get();

    $current_balance = Models\CurrentBalance::firstOrCreate([
      'account_id' => $account_id,
    ]);

    $current_balance->amount = $all_account_transactions->sum(function ($transaction) {
      if ($transaction->type == "deposit") {
        return $transaction->amount;
      } else {
        return -$transaction->amount;
      }
    });
    $current_balance->save();
    return $current_balance;
  }
}
