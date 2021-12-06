<?php

namespace App\Services;

use App\Models\Account;
use App\Models\CurrentBalance;
use App\Models\Transaction;
use Carbon\Carbon;

use Log;

define("FUTURE_MINUTES_THRESHOLD", 3);

class BalanceService
{

    private function calculateBalance($transaction_amount, $transaction_type)
    {
        $is_deposit = $transaction_type === 'deposit';
        $multiplier = $is_deposit ? 1 : -1;
        return $transaction_amount * $multiplier;
    }


    public function updateBalanceWithTransaction($new_transaction, $original_transaction = null)
    {
        $current_balance = CurrentBalance::firstOrCreate(['account_id' => $new_transaction->account->id]);
        $current_amount = $current_balance->amount ?: 0;
        $future_amount = $current_balance->future_amount ?: 0;
        $now = now();


        if ($original_transaction) {
            $original_transaction = new Transaction($original_transaction);
            $old_transaction_date = new Carbon($original_transaction->transaction_date);
            $transaction_amount = $original_transaction->amount;
            if ($old_transaction_date <= $now->add(FUTURE_MINUTES_THRESHOLD, 'minutes')) {
                $current_amount -= $this->calculateBalance($transaction_amount, $original_transaction->type);
            }
            $future_amount -= $this->calculateBalance($transaction_amount, $original_transaction->type);
        }

        if ($new_transaction) {
            $new_transaction_date = new Carbon($new_transaction->transaction_date);
            $transaction_amount = $new_transaction->amount;
            if ($new_transaction_date <= $now->add(FUTURE_MINUTES_THRESHOLD, 'minutes')) {
                $current_amount += $this->calculateBalance($transaction_amount, $new_transaction->type);
            }
            $future_amount += $this->calculateBalance($transaction_amount, $new_transaction->type);
        }

        $current_balance->amount = $current_amount;
        $current_balance->future_amount = $future_amount;
        $current_balance->save();
        return $current_balance;
    }

    public function updateBalanceForAccount($account_id)
    {
        $account = Account::find($account_id);
        $all_account_transactions = $account->transactions;

        $current_balance = CurrentBalance::firstOrCreate([
            'account_id' => $account_id,
        ]);


        $current_balance->amount = $account->starting_balance ?: 0;
        $current_balance->future_amount = $account->starting_balance ?: 0;

        $current_balance->future_amount += $all_account_transactions
            ->sum(function ($transaction) {
                return $this->calculateBalance($transaction->amount, $transaction->type);
            });
        $current_balance->amount += $all_account_transactions
            ->where('transaction_date', '<=', now()->add(FUTURE_MINUTES_THRESHOLD, 'minutes'))
            ->sum(function ($transaction) {
                return $this->calculateBalance($transaction->amount, $transaction->type);
            });


        $current_balance->save();
        return $current_balance;
    }
}
