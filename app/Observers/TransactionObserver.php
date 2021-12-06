<?php

namespace App\Observers;

use App\Models\Transaction;

use BalanceService;
use Log;

class TransactionObserver
{

    private $service;

    public function __construct(BalanceService $service)
    {
        $this->service = $service;
    }

    public function created(Transaction $transaction)
    {
        Log::debug("Transaction created: {$transaction->id}");
        $this->service->updateBalanceWithTransaction($transaction);
    }

    public function updated(Transaction $transaction)
    {
        Log::debug("Transaction updated: {$transaction->id}, from {$transaction->getOriginal('amount')} on {$transaction->getOriginal('transaction_date')} to {$transaction->amount} on {$transaction->transaction_date}");
        $this->service->updateBalanceWithTransaction($transaction, $transaction->getOriginal());
    }

    public function deleted(Transaction $transaction)
    {
        $this->service->updateBalanceForAccount($transaction->account_id);
    }

    public function restored(Transaction $transaction)
    {
        $this->service->updateBalanceForAccount($transaction->account_id);
    }

    public function forceDeleted(Transaction $transaction)
    {
        $this->service->updateBalanceForAccount($transaction->account_id);
    }
}
