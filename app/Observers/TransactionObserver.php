<?php

namespace App\Observers;

use App\Jobs\UpdateSingleAccountBalanceJob;
use App\Models\Transaction;

class TransactionObserver
{
    public function created(Transaction $transaction)
    {
        $this->dispatchBalanceRefresh($transaction->getAttribute('account_id'));
    }

    public function updated(Transaction $transaction)
    {
        $originalAccountId = $transaction->getOriginal('account_id');

        if ($originalAccountId && $originalAccountId !== $transaction->getAttribute('account_id')) {
            $this->dispatchBalanceRefresh($originalAccountId);
        }

        $this->dispatchBalanceRefresh($transaction->getAttribute('account_id'));
    }

    public function deleted(Transaction $transaction)
    {
        $this->dispatchBalanceRefresh($transaction->getAttribute('account_id'));
    }

    public function restored(Transaction $transaction)
    {
        $this->dispatchBalanceRefresh($transaction->getAttribute('account_id'));
    }

    public function forceDeleted(Transaction $transaction)
    {
        $this->dispatchBalanceRefresh($transaction->getAttribute('account_id'));
    }

    protected function dispatchBalanceRefresh($accountId)
    {
        if (empty($accountId)) {
            return;
        }

        UpdateSingleAccountBalanceJob::dispatch($accountId);
    }
}
