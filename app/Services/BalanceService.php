<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Helpers\WithHelper;
use App\Models;


class BalanceService {

  public function updateBalanceForAccount($account_id) {
    $account = Models\Account::find($account_id);
    $all_account_transactions = $account->transactions;

    $current_balance = Models\CurrentBalance::firstOrCreate([
      'account_id' => $account_id,
    ]);

    $current_balance->amount = $account->starting_balance ?: 0;
    $current_balance->amount += $all_account_transactions->sum(function ($transaction) use ($account) {
      // $calculation_multiplier = $account->accountType->name == "Credit" ? -1 : 1;
      $calculation_multiplier = 1;
      if ($transaction->type == "deposit") {
        return $transaction->amount * $calculation_multiplier;
      } else {
        return -$transaction->amount * $calculation_multiplier;
      }
    });
    $current_balance->save();
    return $current_balance;
  }
}
