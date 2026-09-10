# Recurring Transactions

## Overview

Recurring Transactions are templates for transactions that repeat on a scheduled basis. Instead of manually creating the same transaction multiple times, users can define a recurring pattern (e.g., "every 2 weeks", "monthly") and the system generates actual `Transaction` records based on that schedule.

A recurring transaction belongs to an `Account` and references a `TransactionName` for consistent labeling. It supports various scheduling options including start/end dates, custom frequencies, and prior creation windows (to show the transaction on your balance sheet before the actual date).

## Data Model

**Model:** `App\Models\RecurringTransaction`
**Location:** `app/Models/RecurringTransaction.php`

### Fields

| Field                                    | Type     | Description                                                 |
| ---------------------------------------- | -------- | ----------------------------------------------------------- |
| `id`                                     | uuid     | Primary key                                                 |
| `name`                                   | string   | Title of the recurring transaction                          |
| `description`                            | string   | Description of the recurring transaction                    |
| `frequency`                              | integer  | How often (numeric multiplier, e.g., 2 for "every 2 weeks") |
| `iterator`                               | string   | Time unit (daily, weekly, monthly, yearly)                  |
| `create_prior_to_iterator`               | float    | Days before the actual date to show on balance sheet        |
| `start`                                  | datetime | When the recurring transaction begins                       |
| `end`                                    | datetime | When the recurring transaction stops (nullable)             |
| `account_id`                             | integer  | Foreign key to `accounts` table                             |
| `transaction_name_id`                    | integer  | Foreign key to `transaction_names` table                    |
| `type`                                   | string   | "Withdrawal" or "Deposit"                                   |
| `amount`                                 | float    | Amount of the transaction                                   |
| `cleared`                                | boolean  | Whether generated transactions are auto-marked as cleared   |
| `last_run`                               | datetime | Last time a transaction was generated (nullable)            |
| `created_at`, `updated_at`, `deleted_at` | datetime | Timestamps (hidden in API responses)                        |

### Relationships

- **belongsTo Account:** The account this recurring transaction belongs to
- **belongsTo TransactionName:** The categorization/naming template for generated transactions
- **Eager-loaded:** Always includes `transactionName` and `account.owner` to avoid N+1 queries

## Service Layer

**Service:** `App\Services\RecurringTransactionsService`
**Location:** `app/Services/RecurringTransactionsService.php`
**Interface:** `App\Services\IRecurringTransactionsService`

### Methods

#### `fetchRecurringTransactions(): Collection`

Returns all recurring transactions with a start date on or before the current time, regardless of user ownership. Used internally for scheduling jobs.

#### `fetchRecurringTransactionsForUser(string $user_id): Collection`

Returns all recurring transactions owned by the given user (via account ownership), ordered by `start` date descending.

#### `fetchRecurringTransactionForUser(int $recurring_transaction_id, string $user_id): RecurringTransaction`

Fetches a single recurring transaction by ID, verifying the user owns the associated account.

#### `addRecurringTransaction(RecurringTransaction $recurring_transaction): RecurringTransaction`

Persists a new recurring transaction to the database and returns it.

#### `addTransactionFromRecurringTransaction(RecurringTransaction $recurring_transaction, $transaction_date): Transaction`

**Critical method:** Generates an actual `Transaction` record from a recurring template.

- Copies all fields from the recurring transaction
- Sets `transaction_date` to the provided date
- Sets `recurring_transaction_id` back-reference
- Updates `last_run` on the recurring transaction to the computed due date (`$transaction_date`), not the current timestamp
- Returns the newly created `Transaction`

#### `updateRecurringTransaction(RecurringTransaction $recurring_transaction, $updated_recurring_transaction): RecurringTransaction`

Updates a recurring transaction in-place using Eloquent's `update()` method.

**Note:** For audit trail support, consider integrating spatie/laravel-activitylog to automatically track all changes.

#### `deleteRecurringTransaction(RecurringTransaction $recurring_transaction): bool`

Soft-deletes (via SoftDeletes trait) and returns `true`.

## API Endpoints

**Controller:** `App\Http\Controllers\Api\RecurringTransactionsController`
**Location:** `app/Http/Controllers/Api/RecurringTransactionsController.php`
**Status:** ⚠️ **Routes are commented out in `routes/api.php` (line 55)** — endpoints are not currently exposed.

### Endpoint Specifications

#### `GET /api/recurring-transactions`

**Method:** `index(Request $request, RecurringTransactionsService $service)`

Returns all recurring transactions for the authenticated user. The `transactionName` field is removed from the response before returning.

**Response:** Collection of RecurringTransaction objects (with `transactionName` unset)

---

#### `POST /api/recurring-transactions`

**Method:** `store(Request $request, RecurringTransactionsService $service)`

Creates a new recurring transaction.

**Authorization:** Checks that the authenticated user owns the account specified in the request.
**Body:** `account_id` and other RecurringTransaction fields
**Response:** The newly created RecurringTransaction

---

#### `GET /api/recurring-transactions/{id}`

**Method:** `show(Request $request, RecurringTransaction $recurring_transaction)`

Retrieves a single recurring transaction.

**Authorization:** Checks that the authenticated user owns the account.
**Response:** RecurringTransaction object

---

#### `PUT/PATCH /api/recurring-transactions/{id}`

**Method:** `update(Request $request, RecurringTransaction $recurring_transaction, RecurringTransactionsService $service)`

Updates a recurring transaction.

**Authorization:** Checks that the authenticated user owns the account.
**Body:** Fields to update
**Response:** The updated RecurringTransaction

---

#### `DELETE /api/recurring-transactions/{id}`

**Method:** `destroy(Request $request, RecurringTransaction $recurring_transaction, RecurringTransactionsService $service)`

Deletes a recurring transaction.

**Authorization:** Checks that the authenticated user owns the account.
**Response:** Boolean (true)

## Authorization

All endpoints (except `index`) use the `isAccountOwner($user_id, $account_id)` helper method to verify ownership:

```php
private function isAccountOwner($user_id, $account_id) {
    return Account::where('id', $account_id)->where('owner_id', $user_id)->exists();
}
```

This uses an optimized `exists()` query instead of fetching the full Account record.

Unauthorized requests receive a `403 Forbidden` response with the message: _"User does not have access to this account."_

## Audit Logging

Recurring transaction changes are automatically logged using [spatie/laravel-activitylog](https://github.com/spatie/laravel-activitylog). The `RecurringTransaction` model uses the `LogsActivity` trait to track changes to all financial fields:

- `name`, `description`, `frequency`, `iterator`, `create_prior_to_iterator`
- `start`, `end`, `type`, `amount`, `cleared`

Query activity logs:
```php
$activities = $recurringTransaction->activities()->get();
foreach ($activities as $activity) {
    echo "{$activity->causer->name} {$activity->description}d this model";
    print_r($activity->changes());
}
```

## Scheduled Processing

Recurring transactions are automatically processed every 5 minutes via `ProcessRecurringTransactionsJob`, which:

1. Fetches all recurring transactions with a start date on or before now
2. Calculates the next due date based on `frequency` and `iterator`
3. Dispatches `CreateTransactionFromRecurringTransactionJob` to generate a new `Transaction` if the due date has passed and (when set) is not after `end`
4. Updates `last_run` to the computed due date

**Schedule:** Every 5 minutes via `app/Console/Kernel.php`
**File:** `app/Jobs/ProcessRecurringTransactionsJob.php`

> Note: an older, duplicate `recurring-transactions:process` Artisan command previously ran alongside this job and has been removed — it independently read the same templates and caused duplicate transaction generation. Any external cron/ops tooling invoking that command directly must switch to relying on the job's schedule entry instead.
