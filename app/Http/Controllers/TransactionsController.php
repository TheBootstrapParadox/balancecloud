<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Transaction;
use App\Services\AccountsService;
use App\Services\TransactionsService;

class TransactionsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
      return TransactionsService::fetchAllTransactionsForUser($request, $request->user()->id);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Transaction $transaction)
    {
			$account = Account::findOrFail($request->account_id);

			// TODO: Confirm Account Owner

			return TransactionsService::addTransaction(new Transaction($request->all()));
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Transaction $transaction)
    {
      if (Account::where('id',$transaction->account_id)->first()->owner_id == $request->user()->id) {
        return TransactionsService::fetchTransactionForUser($request, $request->user()->id, $transaction->id);
      } else {
        abort(403, 'User does not have access to this transaction.');
      }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Transaction $transaction)
    {
      $account = AccountsService::fetchAllAccountsForUser($request, $request->user()->id)->firstWhere('id', $transaction->account_id);
      if (!$account) {
        abort(403, 'User does not have access to this transaction.');
      }
      return TransactionsService::updateTransaction($transaction, $request->input());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Transaction $transaction)
    {
        //
    }
}
