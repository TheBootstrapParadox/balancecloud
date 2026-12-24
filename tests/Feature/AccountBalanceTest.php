<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\CurrentBalance;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AccountBalanceTest extends TestCase
{
    use DatabaseTransactions;

    private Account $account;

    protected function setUp(): void
    {
        parent::setUp();

        $this->account = Account::create([
            'owner_id' => User::factory()->create()->id,
            'name' => 'Balance test account',
            'starting_balance' => 100,
        ]);
    }

    private function transaction(string $type, float $amount, $date = null): Transaction
    {
        return Transaction::create([
            'account_id' => $this->account->id,
            'name' => 'Balance test entry',
            'cleared' => false,
            'type' => $type,
            'amount' => $amount,
            'transaction_date' => $date ?? now()->subDay(),
        ]);
    }

    private function assertBalance(float $current, float $future): void
    {
        $balance = CurrentBalance::where('account_id', $this->account->id)->firstOrFail();

        $this->assertEqualsWithDelta($current, $balance->amount, 0.001, 'current balance');
        $this->assertEqualsWithDelta($future, $balance->future_amount, 0.001, 'future balance');
    }

    #[Test]
    public function deposits_add_and_withdrawals_subtract_from_the_starting_balance()
    {
        $this->transaction('deposit', 50.25);
        $this->transaction('withdrawal', 20.10);

        $this->assertBalance(130.15, 130.15);
    }

    #[Test]
    public function a_future_dated_transaction_only_changes_the_future_balance()
    {
        $this->transaction('withdrawal', 40, now()->addWeek());

        $this->assertBalance(100, 60);
    }

    #[Test]
    public function editing_and_deleting_a_transaction_recalculates_the_balance()
    {
        $transaction = $this->transaction('withdrawal', 30);

        $transaction->update(['amount' => 10]);
        $this->assertBalance(90, 90);

        $transaction->delete();
        $this->assertBalance(100, 100);
    }
}
