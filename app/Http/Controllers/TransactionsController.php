<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Models\Transaction;

use AccountsService;
use TransactionsService;

class TransactionsController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request, TransactionsService $transactions_service)
  {
    return $transactions_service->fetchAllTransactionsForUser($request, $request->user()->id)->map(function($item) {
      $name = $item->transactionName ? $item->transactionName->name : $item->name;
      $item->name = $name;
      unset($item->transactionName);
      return $item;
    });;
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request, Transaction $transaction, TransactionsService $transactions_service)
  {
		$account = Account::findOrFail($request->account_id);

		// TODO: Confirm Account Owner

		return $transactions_service->addTransaction(new Transaction($request->all()));
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Transaction  $transaction
   * @return \Illuminate\Http\Response
   */
  public function show(Request $request, Transaction $transaction, TransactionsService $transactions_service)
  {
    if (Account::where('id',$transaction->account_id)->first()->owner_id == $request->user()->id) {
      return $transactions_service->fetchTransactionForUser($request, $request->user()->id, $transaction->id);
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
  public function update(Request $request, Transaction $transaction, AccountsService $accounts_service, TransactionsService $transactions_service)
  {
    $account = $accounts_service->fetchAllAccountsForUser($request, $request->user()->id)->firstWhere('id', $transaction->account_id);
    if (!$account) {
      abort(403, 'User does not have access to this transaction.');
    }
    return $transactions_service->updateTransaction($transaction, $request->input());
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
