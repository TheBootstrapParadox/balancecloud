<?php

namespace App\Services;

use App\Helpers\WithHelper;
use App\Models\Transaction;
use App\Models\TransactionName;
use App\Models\TransactionNote;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class TransactionsService
{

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
