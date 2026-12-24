<?php

namespace Tests\Feature\Admin;

use App\Models\Account;
use App\Models\Passport\Client;
use App\Models\Role;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-32: the admin account page lists one account's transactions.
 */
class AccountTransactionsTest extends TestCase
{
    use DatabaseTransactions;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        // The admin dashboard client is public and may take only the dashboard scope (BAL-41).
        $this->client = Client::factory()->password()->create(['secret' => null, 'allowed_scopes' => ['dashboard']]);
        Client::factory()->personalAccess()->create();
        User::factory()->create(['username' => 'accountadmin'])
            ->roles()->attach(Role::firstOrCreate(['name' => 'admin']));
    }

    private function dashboardToken(): string
    {
        return $this->postJson('/auth/login', [
            'grant_type' => 'password',
            'username' => 'accountadmin',
            'password' => 'password',
            'client_id' => $this->client->id,
            'scope' => ['dashboard'],
        ])->assertOk()->json('accessToken');
    }

    #[Test]
    public function it_lists_only_the_transactions_of_the_requested_account()
    {
        $owner = User::factory()->create();
        $account = Account::create(['owner_id' => $owner->id, 'name' => 'Wanted']);
        $other = Account::create(['owner_id' => $owner->id, 'name' => 'Other']);

        $mine = collect([
            $this->transactionOn($account, 'First'),
            $this->transactionOn($account, 'Second'),
        ]);
        $this->transactionOn($other, 'Elsewhere');

        $response = $this->withToken($this->dashboardToken())
            ->getJson("/api/admin/v1/accounts/{$account->id}/transactions")
            ->assertOk();

        $ids = collect($response->json())->pluck('id')->sort()->values()->all();
        $this->assertSame($mine->pluck('id')->sort()->values()->all(), $ids);
    }

    private function transactionOn(Account $account, string $name): Transaction
    {
        return Transaction::create([
            'account_id' => $account->id,
            'type' => 'withdrawal',
            'transaction_date' => now()->toDateString(),
            'name' => $name,
            'amount' => 5.00,
            'cleared' => false,
        ]);
    }

    #[Test]
    public function an_unknown_account_is_not_found()
    {
        $this->withToken($this->dashboardToken())
            ->getJson('/api/admin/v1/accounts/'.Str::uuid().'/transactions')
            ->assertNotFound();
    }
}
