<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Services\BalanceService;

class TransactionObserver
{

    private $service;

    public function __construct(BalanceService $service)
    {
        $this->service = $service;
    }

    public function created(Transaction $transaction)
    {
        $this->service->updateBalanceWithTransaction($transaction);
    }

    public function updated(Transaction $transaction)
    {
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
