<?php

namespace Tests\Unit;

use App\Models\Transaction;
use App\Observers\TransactionObserver;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TransactionObserverTest extends TestCase
{
    use WithFaker;

    #[Test]
    public function it_dispatches_balance_refresh_when_transaction_is_created() {
        $transaction = new Transaction();
        $transaction->account_id = 42;

        $observer = new TestableTransactionObserver();
        $observer->created($transaction);

        $this->assertSame([42], $observer->dispatchedAccountIds);
    }

    #[Test]
    public function it_dispatches_balance_refresh_for_both_accounts_when_transaction_account_changes() {
        $transaction = new Transaction(['account_id' => 2]);
        $transaction->syncOriginal();
        $transaction->account_id = 1;

        $observer = new TestableTransactionObserver();
        $observer->updated($transaction);

        $this->assertSame([2, 1], $observer->dispatchedAccountIds);
    }
}

class TestableTransactionObserver extends TransactionObserver {
    public array $dispatchedAccountIds = [];

    protected function dispatchBalanceRefresh($accountId) {
        $this->dispatchedAccountIds[] = $accountId;
    }
}
