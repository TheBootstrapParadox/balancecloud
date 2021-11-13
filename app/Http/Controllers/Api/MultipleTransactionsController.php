<?php

namespace App\Http\Controllers\Api;

use App\Models\Account;
use App\Models\Transaction;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use TransactionsService;

class MultipleTransactionsController extends Controller
{

    private function isAccountOwner($user_id, $account_id) {
        return Account::where('id', $account_id)->first()->owner_id == $user_id;
    }

    public function storeMultiple(Request $request, TransactionsService $transactions_service)
    {
        $transactions = collect($request->input());
        $completed_transactions = [];

        $transactions->each(function($transaction) use ($request, $transactions_service, &$completed_transactions) {
            $the_new_transaction = new Transaction($transaction);
            array_push($completed_transactions, 
                app('App\Http\Controllers\Api\AccountTransactionsController')
                    ->store(
                        $request,
                        $the_new_transaction->account_id,
                        $the_new_transaction,
                        $transactions_service)
            );
        });

        return response($completed_transactions);
    }

}
