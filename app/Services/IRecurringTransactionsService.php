<?php

namespace App\Services;

use Illuminate\Support\Collection;
use App\Models\RecurringTransaction;
use App\Models\Transaction;

interface IRecurringTransactionsService {
    public function fetchRecurringTransactions(): Collection;
    public function fetchRecurringTransactionsForUser(string $user_id): Collection;
    public function fetchRecurringTransactionForUser(string $recurring_transaction_id, string $user_id): RecurringTransaction;
    public function addRecurringTransaction(RecurringTransaction $recurring_transaction): RecurringTransaction;
    public function addTransactionFromRecurringTransaction(RecurringTransaction $recurring_transaction, $transaction_date): Transaction;
    public function updateRecurringTransaction(RecurringTransaction $recurring_transaction, $updated_recurring_transaction): RecurringTransaction;
    public function deleteRecurringTransaction(RecurringTransaction $recurring_transaction): bool;
}