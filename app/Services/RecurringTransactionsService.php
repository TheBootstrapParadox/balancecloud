<?php

namespace App\Services;

use App\Models\RecurringTransaction;
use App\Models\Transaction;
use App\Models\TransactionName;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

use Carbon\Carbon;

class RecurringTransactionsService implements IRecurringTransactionsService{

    public function fetchRecurringTransactions(): Collection
    {
        return RecurringTransaction::where('start', '<=', Carbon::now())->get();
    }

    public function fetchRecurringTransactionsForUser(string $user_id): Collection
    {
        $builder = RecurringTransaction::whereHas('account', function (Builder $query) use ($user_id) {
            $query->where('owner_id',$user_id);
        })
        ->orderBy('start','DESC');
        
        return $builder->get();
        
        $transaction_builder->get();
    }

    public function fetchRecurringTransactionForUser(int $recurring_transaction_id, string $user_id): RecurringTransaction
    {
        return RecurringTransaction::
        where('id', $recurring_transaction_id)
        ->whereHas('account', function (Builder $query) use ($user_id) {
            $query->where('owner_id',$user_id);
        })
        ->first();
    }

    public function addRecurringTransaction(RecurringTransaction $recurring_transaction): RecurringTransaction
    {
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
        $this->deleteRecurringTransaction($recurring_transaction);
        return $this->addRecurringTransaction(new RecurringTransaction($updated_recurring_transaction));
    }

    public function deleteRecurringTransaction(RecurringTransaction $recurring_transaction): bool
    {
        $recurring_transaction->delete();
        return true;
    }
}
