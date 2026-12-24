<?php

namespace App\Services;

use App\Helpers\WithHelper;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\TransactionName;
use App\Models\TransactionNote;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionsService
{
    // Fields a client may set on a transaction. Anything else in a request (ids of
    // names or recurring transactions, owner-side keys) is server-owned and ignored.
    public const CLIENT_FIELDS = ['account_id', 'type', 'transaction_date', 'name', 'amount', 'cleared'];

    // RFC 4122 variants 1 to 8 with the 8, 9, a or b variant bits. The nil UUID does not match.
    private const UUID_PATTERN = '/^[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i';

    /**
     * The client's UUID for a new transaction, lower-cased. Null when the request has no id:
     * absent, null, empty, or the 0 that the CLI sends as a placeholder. Any other value
     * must be a UUID.
     */
    public static function clientId(array $input): ?string
    {
        $raw = $input['id'] ?? null;
        if ($raw === null || $raw === '' || $raw === 0 || $raw === '0') {
            return null;
        }
        if (!is_string($raw) || !preg_match(self::UUID_PATTERN, $raw)) {
            throw ValidationException::withMessages(['id' => ['The id must be a UUID.']]);
        }
        return strtolower($raw);
    }

    /**
     * Stores a transaction for a user. A valid client UUID is kept. Repeating a create of a
     * live transaction that this user already holds in this account returns that record and
     * writes nothing. Any other use of the id (another user's record, a deleted record, or
     * another account of this user) is refused with the same answer, so the id reveals nothing.
     *
     * @return array{0: Transaction, 1: bool} the transaction, and whether this call created it
     */
    public function storeForUser(string $user_id, string $account_id, array $input): array
    {
        $account = Account::where('owner_id', $user_id)->whereKey($account_id)->first();
        if (!$account) {
            abort(404, 'Account not found.');
        }

        $client_id = self::clientId($input);
        if ($client_id !== null) {
            $existing = $this->liveReplayFor($user_id, $account->id, $client_id);
            if ($existing) {
                return [$existing, false];
            }
        }

        $note = is_array($input['notes'] ?? null) ? ($input['notes']['note'] ?? null) : ($input['notes'] ?? null);
        $note = is_string($note) && $note !== '' ? new TransactionNote(['note' => $note]) : null;

        try {
            $transaction = DB::transaction(function () use ($input, $account, $client_id, $note) {
                $transaction = new Transaction(Arr::only($input, self::CLIENT_FIELDS));
                $transaction->account_id = $account->id;
                if ($client_id !== null) {
                    $transaction->id = $client_id;
                }
                return $this->addTransaction($transaction, $note);
            });
        } catch (QueryException $e) {
            // Two identical creates raced: the second hits the primary key. Answer it as a replay.
            if ($client_id !== null && $this->isDuplicateKey($e)) {
                $existing = $this->liveReplayFor($user_id, $account->id, $client_id);
                if ($existing) {
                    return [$existing, false];
                }
            }
            throw $e;
        }

        return [$transaction, true];
    }

    /**
     * The live record for this id when this user holds it in this account. Aborts with 409
     * for any other record that uses the id, live or deleted, whoever owns it.
     */
    private function liveReplayFor(string $user_id, string $account_id, string $id): ?Transaction
    {
        $found = Transaction::withTrashed()->whereKey($id)->first();
        if (!$found) {
            return null;
        }

        $owner_id = Account::withTrashed()->whereKey($found->account_id)->value('owner_id');
        $is_same_record = !$found->trashed()
            && (string) $owner_id === $user_id
            && (string) $found->account_id === $account_id;
        if (!$is_same_record) {
            abort(409, 'The id is already in use.');
        }

        return $found;
    }

    private function isDuplicateKey(QueryException $e): bool
    {
        return ($e->errorInfo[0] ?? null) === '23000';
    }

    public function fetchAllTransactionsForUser($with, $search, $user_id)
    {
        $builder = WithHelper::build($with, Transaction::class)
            ->whereHas('account', function (Builder $query) use ($user_id) {
                $query->where('owner_id', $user_id);
            })
            // Using a JOIN statement instead of whereHas for better performance:
            // ->join('accounts', 'transactions.account_id', '=', 'accounts.id')
            // ->where('accounts.owner_id', $user_id)
            ->orderBy('transactions.transaction_date', 'DESC');

        foreach ($search as $key => $value) {
            switch ($key) {
                case 'account_id':
                    $builder->where('account_id', $value);
                    break;
                case 'name':
                    if ($value) {
                        $builder
                            ->whereHas('transactionName', function ($query) use ($value) {
                                return $query->where('name', 'like', "%{$value}%");
                            });
                        // Using a JOIN statement instead of whereHas for better performance:
                        // ->join('transaction_names', 'transactions.transaction_name_id', '=', 'transaction_names.id')
                        // ->where('transaction_names.name', 'like', "%{$value}%");

                    }
                    break;
                case 'cleared':
                case 'show_cleared':
                    if ($value !== null && $value === 'false') {
                        $builder->where('cleared', false);
                    }
                    break;
                case 'min_date':
                    $builder->where('transaction_date', '>=', $value);
                    break;
                case 'max_date':
                    $builder->where('transaction_date', '<=', $value);
                    break;
                case 'skip':
                    $builder->skip($value);
                    break;
                case 'take':
                    $builder->take($value);
                    break;
            }
        }
        return $builder->get();
    }

    public function fetchTransactionForUser(Request $request, $user_id, $transaction_id)
    {
        return WithHelper::build($request->with, Transaction::class)
            ->where('id', $transaction_id)
            ->whereHas('account', function (Builder $query) use ($user_id) {
                $query->where('owner_id', $user_id);
            })
            ->first();
    }

    public function addTransaction(Transaction $transaction, TransactionNote $notes = null)
    {
        if (!$transaction->transaction_name_id) {
            $transaction_name = TransactionName::firstOrCreate([
                'name' => $transaction->name,
                'user_id' => $transaction->account()->first()->owner_id
            ]);
            $transaction_name->touch();
            $transaction->transaction_name_id = $transaction_name->id;
        }
        $transaction->save();
        if ($notes && $notes['note']) {
            $this->createOrUpdateTransactionNote($transaction, $notes);
        }
        return $transaction;
    }

    public function updateTransaction(Transaction $transaction, $updated_transaction)
    {
        if (array_key_exists('notes', $updated_transaction) && $updated_transaction['notes']) {
            $notes = $updated_transaction['notes'];
            $notes['transaction_id'] = $updated_transaction['id'];
            unset($updated_transaction['notes']);
            $note = TransactionNote::firstOrCreate(
                [
                    'transaction_id' => $transaction->id
                ]
            );
            $note->note = $notes['note'];
            $note->save();
        }
        $transaction_name = TransactionName::firstOrCreate([
            'name' => $updated_transaction['name'],
            'user_id' => $transaction->account()->first()->owner_id
        ]);
        $transaction_name->touch();
        $updated_transaction['transaction_name_id'] = $transaction_name->id;
        $updated_transaction['transaction_date'] = date('Y-m-d H:i:s', strtotime($updated_transaction['transaction_date']));
        $transaction->update($updated_transaction);
        return $transaction;
    }

    public function createOrUpdateTransactionNote(Transaction $transcation, TransactionNote $notes)
    {
        $note = TransactionNote::create(
            [
                'transaction_id' => $transcation->id,
                'note' => $notes['note']
            ]
        );
    }

    public function deleteTransaction(Transaction $transaction)
    {
        $transaction->delete();
        return true;
    }
}
