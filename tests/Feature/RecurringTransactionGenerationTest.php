<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\RecurringTransactionsController;
use App\Jobs\ProcessRecurringTransactionsJob;
use App\Models\Account;
use App\Models\RecurringTransaction;
use App\Models\Transaction;
use App\Models\TransactionName;
use App\Models\User;
use App\Services\RecurringTransactionsService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class RecurringTransactionGenerationTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;
    private Account $account;
    private TransactionName $transactionName;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->account = Account::create([
            'owner_id' => $this->user->id,
            'name' => 'Test Account',
        ]);
        $this->transactionName = TransactionName::create([
            'user_id' => $this->user->id,
            'name' => 'Test Recurring Payment',
        ]);
    }

    private function makeRecurringTransaction(array $overrides = []): RecurringTransaction
    {
        return RecurringTransaction::create(array_merge([
            'name' => 'Test Recurring Payment',
            'description' => null,
            'frequency' => 1,
            'iterator' => 'daily',
            'create_prior_to_iterator' => 0,
            'start' => Carbon::now()->subDay()->subMinute(),
            'end' => null,
            'account_id' => $this->account->id,
            'transaction_name_id' => $this->transactionName->id,
            'type' => 'withdrawal',
            'amount' => 10.00,
            'cleared' => false,
        ], $overrides));
    }

    #[Test]
    public function last_run_is_persisted_as_the_computed_due_date_not_execution_time()
    {
        $recurring = $this->makeRecurringTransaction();
        $expectedDueDate = $recurring->start->copy()->addDay();

        (new ProcessRecurringTransactionsJob())->handle();

        $fresh = $recurring->fresh();
        $this->assertNotNull($fresh->last_run);
        $this->assertTrue($fresh->last_run->equalTo($expectedDueDate), 'last_run should equal the computed due date, not the execution time');
    }

    #[Test]
    public function a_due_template_does_not_generate_twice_across_two_scheduler_ticks()
    {
        $recurring = $this->makeRecurringTransaction();

        (new ProcessRecurringTransactionsJob())->handle();
        $this->assertSame(1, Transaction::where('recurring_transaction_id', $recurring->id)->count());

        // Second tick, immediately after: next due date is now in the future, so nothing new should generate.
        (new ProcessRecurringTransactionsJob())->handle();
        $this->assertSame(1, Transaction::where('recurring_transaction_id', $recurring->id)->count());
    }

    #[Test]
    public function a_due_yearly_template_does_not_regenerate_on_a_second_tick()
    {
        $recurring = $this->makeRecurringTransaction([
            'iterator' => 'yearly',
            'start' => Carbon::now()->subYear()->subMinute(),
        ]);

        (new ProcessRecurringTransactionsJob())->handle();
        $this->assertSame(1, Transaction::where('recurring_transaction_id', $recurring->id)->count());

        (new ProcessRecurringTransactionsJob())->handle();
        $this->assertSame(1, Transaction::where('recurring_transaction_id', $recurring->id)->count());
    }

    #[Test]
    public function a_template_past_its_end_date_is_not_generated()
    {
        // The template's single next due date (start + 1 day) falls after `end`,
        // so this occurrence must be skipped.
        $recurring = $this->makeRecurringTransaction([
            'start' => Carbon::now()->subDays(2),
            'end' => Carbon::now()->subDays(1)->subMinute(),
        ]);

        (new ProcessRecurringTransactionsJob())->handle();

        $this->assertSame(0, Transaction::where('recurring_transaction_id', $recurring->id)->count());
    }

    #[Test]
    public function a_template_with_no_end_date_generates_as_normal()
    {
        $recurring = $this->makeRecurringTransaction(['end' => null]);

        (new ProcessRecurringTransactionsJob())->handle();

        $this->assertSame(1, Transaction::where('recurring_transaction_id', $recurring->id)->count());
    }

    #[Test]
    public function creating_a_recurring_transaction_with_a_name_resolves_a_matching_transaction_name()
    {
        $service = new RecurringTransactionsService();

        $recurring = new RecurringTransaction([
            'name' => 'Brand New Subscription',
            'frequency' => 1,
            'iterator' => 'monthly',
            'create_prior_to_iterator' => 0,
            'start' => Carbon::now()->subDay(),
            'account_id' => $this->account->id,
            'type' => 'withdrawal',
            'amount' => 5.00,
            'cleared' => false,
        ]);

        $saved = $service->addRecurringTransaction($recurring);

        $this->assertNotNull($saved->transaction_name_id);
        $this->assertSame('Brand New Subscription', $saved->transactionName->name);
    }

    #[Test]
    public function updating_a_recurring_transactions_name_updates_the_resolved_transaction_name()
    {
        $recurring = $this->makeRecurringTransaction();
        $service = new RecurringTransactionsService();

        $updated = $service->updateRecurringTransaction($recurring, ['name' => 'Renamed Subscription']);

        $this->assertSame('Renamed Subscription', $updated->fresh()->transactionName->name);
    }

    #[Test]
    public function generated_transaction_reflects_the_supplied_name_end_to_end()
    {
        // Exercises RecurringTransactionsController::store() directly rather than over
        // HTTP: the app's RequireHttps middleware 418s all non-secure requests, which
        // blocks every HTTP-driven feature test in this suite (pre-existing, unrelated
        // to this change) — this still covers the store() -> service -> generation path.
        $request = Request::create('/api/v1/recurring-transactions', 'POST', [
            'name' => 'End To End Subscription',
            'frequency' => 1,
            'iterator' => 'daily',
            'create_prior_to_iterator' => 0,
            'start' => Carbon::now()->subDay()->subMinute()->toDateTimeString(),
            'account_id' => $this->account->id,
            'type' => 'withdrawal',
            'amount' => 15.00,
            'cleared' => false,
        ]);
        $request->setUserResolver(fn () => $this->user);

        $recurring = (new RecurringTransactionsController())->store($request, new RecurringTransactionsService());

        (new ProcessRecurringTransactionsJob())->handle();

        $transaction = Transaction::where('recurring_transaction_id', $recurring->id)->first();
        $this->assertNotNull($transaction);
        $this->assertSame('End To End Subscription', $transaction->transactionName->name);
    }
}
