<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

use App\Helpers\WithHelper;
use App\Models\Account;
use App\Models\CurrentBalance;

use Log;

class BalanceService {

  private function getTheRightOperand($amount, $reverse_multiplier_type, $is_deposit) {
    // $multipler = $reverse_multiplier_type ? -1 : 1;
    $multiplier = 1;
    if ($is_deposit) {
      return $amount * $multiplier;
    } else {
      return -$amount * $multiplier;
    }
  }

  public function updateBalanceWithTransaction($transaction, $old_transaction_amount = 0) {
    $account = $transaction->account;
    $current_balance = CurrentBalance::firstOrCreate([
      'account_id' => $account->id,
    ]);
    $transaction_date = new Carbon($transaction->transaction_date);
    $is_credit_account_type = $account->accountType->name == "Credit";
    $is_deposit = $transaction->type == "deposit";

    if ($transaction_date <= now()->add(5,'minutes')) { // To hopefully handle any discrepancy between server and client
      $current_balance->amount -= $this->getTheRightOperand(
        $old_transaction_amount,
        $is_credit_account_type,
        $is_deposit);
      $current_balance->amount += $this->getTheRightOperand(
        $transaction->amount,
        $is_credit_account_type,
        $is_deposit);
    }
    $current_balance->future_amount -= $this->getTheRightOperand(
      $old_transaction_amount,
      $is_credit_account_type,
      $is_deposit);
    $current_balance->future_amount += $this->getTheRightOperand(
      $transaction->amount,
      $is_credit_account_type,
      $is_deposit);

    $current_balance->save();
    return $current_balance;
  }

  public function updateBalanceForAccount($account_id) {
    $account = Account::find($account_id);
    $all_account_transactions = $account->transactions;

    $current_balance = CurrentBalance::firstOrCreate([
      'account_id' => $account_id,
    ]);

    $current_balance->amount = $account->starting_balance ?: 0;
    $current_balance->future_amount = $account->starting_balance ?: 0;
    $is_credit_account_type = $account->accountType->name == "Credit";

    $current_balance->future_amount += $all_account_transactions
      ->sum(function ($transaction) use ($is_credit_account_type) {
        return $this->getTheRightOperand(
          $transaction->amount,
          $is_credit_account_type,
          $transaction->type == "deposit");
        });
    $current_balance->amount += $all_account_transactions
      ->where('transaction_date','<=', now()->add(5,'minutes'))
      ->sum(function ($transaction) use ($is_credit_account_type) {
        return $this->getTheRightOperand(
          $transaction->amount,
          $is_credit_account_type,
          $transaction->type == "deposit");
        });

    $current_balance->save();
    return $current_balance;
  }
}
