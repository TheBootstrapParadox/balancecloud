<?php

namespace App\Services;

use App\Models\RecurringTransaction;
use App\Models\Transaction;
use App\Models\TransactionName;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

use Carbon\Carbon;

class RecurringTransactionsService implements IRecurringTransactionsService
{

    public function fetchRecurringTransactions(): Collection
    {
        return RecurringTransaction::where('start', '<=', Carbon::now())->get();
    }

    public function fetchRecurringTransactionsForUser(string $user_id): Collection
    {
        $builder = RecurringTransaction::whereHas('account', function (Builder $query) use ($user_id) {
            $query->where('owner_id', $user_id);
        })
            ->orderBy('start', 'DESC');

        return $builder->get();
    }

    public function fetchRecurringTransactionForUser(string $recurring_transaction_id, string $user_id): RecurringTransaction
    {
        return RecurringTransaction::where('id', $recurring_transaction_id)
            ->whereHas('account', function (Builder $query) use ($user_id) {
                $query->where('owner_id', $user_id);
            })
            ->first();
    }

    public function addRecurringTransaction(RecurringTransaction $recurring_transaction): RecurringTransaction
    {
        if (!$recurring_transaction->transaction_name_id) {
            $transaction_name = TransactionName::firstOrCreate([
                'name' => $recurring_transaction->transaction_name,
                'user_id' => $recurring_transaction->account()->first()->owner_id
            ]);
            $transaction_name->touch();
            $recurring_transaction->transaction_name_id = $transaction_name->id;
        }
        $recurring_transaction->save();
        return $recurring_transaction;
    }

    public function addTransactionFromRecurringTransaction(RecurringTransaction $recurring_transaction, $transaction_date): Transaction
    {
        $transcations_service = new TransactionsService;
        $transaction = new Transaction($recurring_transaction->toArray());
        $transaction->transaction_date = $transaction_date;
        $transaction->recurring_transaction_id = $recurring_transaction->id;
        $transaction = $transcations_service->addTransaction($transaction);
        $recurring_transaction->last_run = Carbon::now()->timestamp;
        $recurring_transaction->save();
        return $transaction;
    }

    public function updateRecurringTransaction(RecurringTransaction $recurring_transaction, $updated_recurring_transaction): RecurringTransaction
    {
        if (array_key_exists('transaction_name', $updated_recurring_transaction)) {
            $transaction_name = TransactionName::firstOrCreate([
                'name' => $updated_recurring_transaction['transaction_name'],
                'user_id' => $recurring_transaction->account()->first()->owner_id
            ]);
            $transaction_name->touch();
            $updated_recurring_transaction['transaction_name_id'] = $transaction_name->id;
        }
        $recurring_transaction->update($updated_recurring_transaction);
        return $recurring_transaction;
    }

    public function deleteRecurringTransaction(RecurringTransaction $recurring_transaction): bool
    {
        $recurring_transaction->delete();
        return true;
    }
}
