<?php

namespace App\Services;

use App\Models\RecurringTransaction;

interface IRecurringTransactionsService {
    public function fetchRecurringTransactions();
    public function fetchRecurringTransactionsForUser($user_id);
    public function fetchRecurringTransactionForUser($recurring_transaction_id, $user_id);
    public function addRecurringTransaction(RecurringTransaction $recurring_transaction);
    public function updateRecurringTransaction(RecurringTransaction $recurring_transaction, $updated_recurring_transaction);
    public function deleteRecurringTransaction(RecurringTransaction $recurring_transaction);
}