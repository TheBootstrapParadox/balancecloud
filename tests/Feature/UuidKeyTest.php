<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\RecurringTransaction;
use App\Models\TransactionName;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * BAL-31: models with HasUuid use string keys, so an eager load matches the
 * record that owns each UUID, never another record whose UUID shares its digits.
 */
class UuidKeyTest extends TestCase
{
    use DatabaseTransactions;

    #[Test]
    public function every_model_that_uses_has_uuid_has_a_string_key()
    {
        $checked = [];

        foreach (glob(app_path('Models/*.php')) as $file) {
            $class = 'App\\Models\\'.basename($file, '.php');
            if (! class_exists($class) || ! in_array(\App\Traits\HasUuid::class, class_uses_recursive($class), true)) {
                continue;
            }

            $model = new $class;
            $checked[] = $class;

            $this->assertSame('string', $model->getKeyType(), "$class must use a string key");
            $this->assertFalse($model->getIncrementing(), "$class must not auto-increment");
        }

        $this->assertNotEmpty($checked, 'Expected at least one HasUuid model to check');
    }

    #[Test]
    public function eager_loaded_belongs_to_matches_the_record_with_the_exact_uuid()
    {
        $user = User::factory()->create();
        $account = Account::create(['owner_id' => $user->id, 'name' => 'UUID Account']);

        // Both ids start with the same digits. An integer key would read them both as 12345678.
        $first = $this->namedTransactionWithId($user, '12345678-0000-4000-8000-00000000000a', 'First Name');
        $second = $this->namedTransactionWithId($user, '12345678-0000-4000-8000-00000000000b', 'Second Name');

        $this->recurringFor($account, $first);
        $secondRecurring = $this->recurringFor($account, $second);

        $loaded = RecurringTransaction::query()->whereKey($secondRecurring->id)->first();

        $this->assertSame($second, $loaded->transaction_name_id);
        $this->assertSame('Second Name', $loaded->transactionName->name);
    }

    #[Test]
    public function eager_loading_a_collection_gives_each_record_its_own_relation()
    {
        $user = User::factory()->create();
        $account = Account::create(['owner_id' => $user->id, 'name' => 'UUID Account']);

        $names = [
            '12345678-0000-4000-8000-000000000001' => 'Name One',
            '12345678-0000-4000-8000-000000000002' => 'Name Two',
            'a1b2c3d4-0000-4000-8000-000000000003' => 'Name Three',
            'fe80aaaa-0000-4000-8000-000000000004' => 'Name Four',
        ];

        foreach ($names as $id => $name) {
            $this->namedTransactionWithId($user, $id, $name);
            $this->recurringFor($account, $id);
        }

        $found = RecurringTransaction::query()
            ->whereIn('transaction_name_id', array_keys($names))
            ->get();

        $this->assertCount(4, $found);
        foreach ($found as $recurring) {
            $this->assertSame($names[$recurring->transaction_name_id], $recurring->transactionName->name);
        }
    }

    private function namedTransactionWithId(User $user, string $id, string $name): string
    {
        $model = TransactionName::create(['user_id' => $user->id, 'name' => $name]);
        DB::table('transaction_names')->where('id', $model->id)->update(['id' => $id]);

        return $id;
    }

    private function recurringFor(Account $account, string $transactionNameId): RecurringTransaction
    {
        return RecurringTransaction::create([
            'name' => 'Recurring',
            'description' => null,
            'frequency' => 1,
            'iterator' => 'monthly',
            'create_prior_to_iterator' => 0,
            'start' => Carbon::now()->subDay(),
            'end' => null,
            'account_id' => $account->id,
            'transaction_name_id' => $transactionNameId,
            'type' => 'withdrawal',
            'amount' => 10.00,
            'cleared' => false,
        ]);
    }
}
