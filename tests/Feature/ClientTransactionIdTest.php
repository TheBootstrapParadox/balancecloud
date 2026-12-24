<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\CurrentBalance;
use App\Models\Transaction;
use App\Models\TransactionName;
use App\Models\TransactionNote;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Passport\Passport;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-52: the app gives a new transaction its own UUID and reuses it for later
 * edits, deletes and offline replays. The API keeps a valid client UUID, a repeated
 * create by the same user returns the existing record, and no client can reach
 * another user's record or set server-owned fields.
 */
class ClientTransactionIdTest extends TestCase
{
    use DatabaseTransactions;

    private const CLIENT_ID = 'a1b2c3d4-1111-4aaa-8bbb-000000000001';

    private User $user;
    private Account $account;
    private User $other;
    private Account $otherAccount;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->account = Account::create(['owner_id' => $this->user->id, 'name' => 'Mine']);
        $this->other = User::factory()->create();
        $this->otherAccount = Account::create(['owner_id' => $this->other->id, 'name' => 'Theirs']);

        Passport::actingAs($this->user);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'accountId' => $this->account->id,
            'type' => 'withdrawal',
            'transactionDate' => '2026-12-01T12:00:00',
            'name' => 'Coffee',
            'amount' => 4.5,
            'cleared' => false,
        ], $overrides);
    }

    // 'id' is not fillable, so an explicit id is set on the model before saving.
    private function seedTransaction(array $attributes, ?string $id = null): Transaction
    {
        $transaction = new Transaction($attributes);
        if ($id !== null) {
            $transaction->id = $id;
        }
        $transaction->save();

        return $transaction;
    }

    private function balance(Account $account): float
    {
        return (float) CurrentBalance::where('account_id', $account->id)->value('amount');
    }

    #[Test]
    public function a_create_keeps_a_valid_client_uuid()
    {
        $response = $this->postJson('/api/v1/transactions', $this->payload(['id' => self::CLIENT_ID]));

        $response->assertCreated()->assertJsonPath('id', self::CLIENT_ID);
        $this->assertDatabaseHas('transactions', ['id' => self::CLIENT_ID, 'account_id' => $this->account->id]);
    }

    #[Test]
    public function a_repeated_create_by_the_same_user_returns_the_existing_record_once()
    {
        $body = $this->payload([
            'id' => self::CLIENT_ID,
            'amount' => 25.0,
            'notes' => ['note' => 'Rent share'],
        ]);

        $this->postJson('/api/v1/transactions', $body)->assertCreated();
        $balanceAfterFirst = $this->balance($this->account);

        $second = $this->postJson('/api/v1/transactions', $body);

        $second->assertOk()->assertJsonPath('id', self::CLIENT_ID);
        $this->assertSame(1, Transaction::withTrashed()->where('id', self::CLIENT_ID)->count());
        $this->assertSame(1, Transaction::where('account_id', $this->account->id)->count());
        $this->assertSame(1, TransactionNote::where('transaction_id', self::CLIENT_ID)->count());
        $this->assertSame(1, TransactionName::where('user_id', $this->user->id)->where('name', 'Coffee')->count());
        $this->assertSame($balanceAfterFirst, $this->balance($this->account));
    }

    #[Test]
    public function a_create_without_an_id_still_gets_a_server_uuid()
    {
        $response = $this->postJson('/api/v1/transactions', $this->payload())->assertCreated();

        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/',
            $response->json('id')
        );
    }

    #[Test]
    public function the_multiple_transactions_endpoint_accepts_the_cli_placeholder_id_and_no_id()
    {
        $body = [
            $this->payload(['id' => 0]),
            $this->payload(['name' => 'Bus', 'amount' => 2.0, 'transactionDate' => '2026-12-02T12:00:00']),
            $this->payload(['id' => self::CLIENT_ID, 'name' => 'Tea']),
        ];

        $response = $this->postJson('/api/v1/multiple-transactions', $body)->assertOk();

        $this->assertCount(3, $response->json());
        $this->assertSame(self::CLIENT_ID, $response->json('2.id'));
        $this->assertSame(3, Transaction::where('account_id', $this->account->id)->count());
    }

    #[Test]
    #[\PHPUnit\Framework\Attributes\DataProvider('invalidIds')]
    public function an_id_that_is_not_a_valid_uuid_is_refused_and_nothing_is_created($id)
    {
        $this->postJson('/api/v1/transactions', $this->payload(['id' => $id]))
            ->assertStatus(422);

        $this->assertSame(0, Transaction::where('account_id', $this->account->id)->count());
    }

    public static function invalidIds(): array
    {
        return [
            'not a uuid' => ['not-a-uuid'],
            'sql text' => ["x'; DROP TABLE transactions; --"],
            'integer' => [123456],
            'nil uuid' => ['00000000-0000-0000-0000-000000000000'],
            'wrong variant' => ['a1b2c3d4-1111-4aaa-c000-000000000001'],
        ];
    }

    #[Test]
    public function a_client_id_used_by_another_user_is_refused_and_that_record_is_untouched()
    {
        $theirs = $this->seedTransaction([
            'account_id' => $this->otherAccount->id,
            'type' => 'deposit',
            'transaction_date' => '2026-11-01 12:00:00',
            'name' => 'Their Salary',
            'amount' => 1000,
            'cleared' => true,
        ], self::CLIENT_ID);

        $response = $this->postJson('/api/v1/transactions', $this->payload(['id' => self::CLIENT_ID, 'name' => 'Mine']));

        $response->assertStatus(409)->assertDontSee('Their Salary');
        $theirs->refresh();
        $this->assertSame($this->otherAccount->id, $theirs->account_id);
        $this->assertSame('Their Salary', $theirs->name);
        $this->assertSame(0, Transaction::where('account_id', $this->account->id)->count());
    }

    #[Test]
    public function a_client_id_of_another_users_soft_deleted_record_is_refused()
    {
        $theirs = $this->seedTransaction([
            'account_id' => $this->otherAccount->id,
            'type' => 'deposit',
            'transaction_date' => '2026-11-01 12:00:00',
            'name' => 'Their Salary',
            'amount' => 1000,
            'cleared' => true,
        ], self::CLIENT_ID);
        $theirs->delete();

        $this->postJson('/api/v1/transactions', $this->payload(['id' => self::CLIENT_ID]))
            ->assertStatus(409);

        $this->assertSame(1, Transaction::withTrashed()->where('id', self::CLIENT_ID)->count());
        $this->assertSame(0, Transaction::where('account_id', $this->account->id)->count());
    }

    #[Test]
    public function a_repeated_create_of_a_record_the_user_has_deleted_does_not_bring_it_back()
    {
        $this->postJson('/api/v1/transactions', $this->payload(['id' => self::CLIENT_ID]))->assertCreated();
        $this->deleteJson('/api/v1/transactions/'.self::CLIENT_ID)->assertNoContent();

        $this->postJson('/api/v1/transactions', $this->payload(['id' => self::CLIENT_ID]))
            ->assertStatus(409);

        $this->assertNull(Transaction::find(self::CLIENT_ID));
        $this->assertSame(1, Transaction::withTrashed()->where('id', self::CLIENT_ID)->count());
    }

    #[Test]
    public function the_same_id_in_another_of_the_users_accounts_is_refused()
    {
        $second = Account::create(['owner_id' => $this->user->id, 'name' => 'Second']);
        $this->postJson('/api/v1/transactions', $this->payload(['id' => self::CLIENT_ID]))->assertCreated();

        $this->postJson('/api/v1/transactions', $this->payload([
            'id' => self::CLIENT_ID,
            'accountId' => $second->id,
        ]))->assertStatus(409);

        $this->assertSame($this->account->id, Transaction::find(self::CLIENT_ID)->account_id);
    }

    #[Test]
    public function a_create_cannot_set_server_owned_fields()
    {
        $foreignName = TransactionName::create(['user_id' => $this->other->id, 'name' => 'Their Name']);

        $response = $this->postJson('/api/v1/transactions', $this->payload([
            'id' => self::CLIENT_ID,
            'transactionNameId' => $foreignName->id,
            'recurringTransactionId' => 999,
        ]))->assertCreated();

        $saved = Transaction::find(self::CLIENT_ID);
        $this->assertNotSame($foreignName->id, $saved->transaction_name_id);
        $this->assertNull($saved->recurring_transaction_id);
        $this->assertSame('Coffee', $response->json('name'));
    }

    #[Test]
    public function a_create_into_another_users_account_is_not_found_and_creates_nothing()
    {
        $this->postJson('/api/v1/transactions', $this->payload([
            'id' => self::CLIENT_ID,
            'accountId' => $this->otherAccount->id,
        ]))->assertNotFound();

        $this->postJson('/api/v1/multiple-transactions', [$this->payload([
            'accountId' => $this->otherAccount->id,
        ])])->assertNotFound();

        $this->assertSame(0, Transaction::where('account_id', $this->otherAccount->id)->count());
    }

    #[Test]
    public function other_users_records_look_the_same_as_missing_ones()
    {
        $theirs = $this->seedTransaction([
            'account_id' => $this->otherAccount->id,
            'type' => 'deposit',
            'transaction_date' => '2026-11-01 12:00:00',
            'name' => 'Their Salary',
            'amount' => 1000,
            'cleared' => true,
        ]);
        $missingId = 'a1b2c3d4-2222-4aaa-8bbb-000000000002';

        $this->getJson("/api/v1/transactions/{$theirs->id}")->assertNotFound();
        $this->getJson("/api/v1/transactions/{$missingId}")->assertNotFound();

        $this->putJson("/api/v1/transactions/{$theirs->id}", $this->payload(['name' => 'Hijacked']))
            ->assertNotFound();
        $this->deleteJson("/api/v1/transactions/{$theirs->id}")->assertNotFound();

        $theirs->refresh();
        $this->assertSame('Their Salary', $theirs->name);
        $this->assertNull($theirs->deleted_at);
    }

    #[Test]
    public function an_update_cannot_move_a_record_into_another_users_account()
    {
        $mine = $this->seedTransaction([
            'account_id' => $this->account->id,
            'type' => 'withdrawal',
            'transaction_date' => '2026-12-01 12:00:00',
            'name' => 'Coffee',
            'amount' => 4.5,
            'cleared' => false,
        ], self::CLIENT_ID);

        $this->putJson('/api/v1/transactions/'.self::CLIENT_ID, $this->payload([
            'accountId' => $this->otherAccount->id,
            'name' => 'Coffee',
        ]))->assertNotFound();

        $this->assertSame($this->account->id, $mine->fresh()->account_id);
    }

    #[Test]
    public function an_update_of_the_users_own_record_still_works()
    {
        $this->seedTransaction([
            'account_id' => $this->account->id,
            'type' => 'withdrawal',
            'transaction_date' => '2026-12-01 12:00:00',
            'name' => 'Coffee',
            'amount' => 4.5,
            'cleared' => false,
        ], self::CLIENT_ID);

        $this->putJson('/api/v1/transactions/'.self::CLIENT_ID, $this->payload([
            'name' => 'Tea',
            'amount' => 3.0,
        ]))->assertOk();

        $this->assertSame('Tea', Transaction::find(self::CLIENT_ID)->name);
    }
}
