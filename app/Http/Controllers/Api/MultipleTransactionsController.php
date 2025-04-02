<?php

namespace App\Http\Controllers\Api;

use App\Models\Account;
use App\Models\TransactionNote;
use App\Models\Transaction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use TransactionsService;

class MultipleTransactionsController extends Controller
{

    private $transactionsService;

    public function __construct(TransactionsService $transactions_service) {
        $this->transactionsService = $transactions_service;
    }

    private function isAccountOwner($user_id, $account_id) {
        return Account::where('id', $account_id)->first()->owner_id == $user_id;
    }

    public function storeMultiple(Request $request, TransactionsService $transactions_service)
    {
        $transactions = collect($request->input());
        $completed_transactions = [];

        $transactions->each(function($transaction) use ($request, $transactions_service, &$completed_transactions) {
            $the_new_transaction = new Transaction($transaction);
            $notes = array_key_exists('notes', $transaction) ? (new TransactionNote([
                'note' => $transaction['notes'],
                'transaction_id' => $the_new_transaction->id
            ])) : null;
            array_push($completed_transactions,
                $this->transactionsService->addTransaction($the_new_transaction, $notes)
            );

        });

        return response($completed_transactions);
    }

}
