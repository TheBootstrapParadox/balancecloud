<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\AccountTransactionsController;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\TransactionNote;

use Illuminate\Http\Request;

use AccountsService;
use TransactionsService;

class TransactionsController extends Controller
{

  private function isAccountOwner($user_id, $account_id) {
    return Account::where('id', $account_id)->first()->owner_id == $user_id;
  }

  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request, TransactionsService $transactions_service)
  {
    return $transactions_service
      ->fetchAllTransactionsForUser($request->with, $request->input(), $request->user()->id)
      ->map(function($item) {
        $name = $item->transactionName ? $item->transactionName->name : $item->name;
        $item->name = $name;
        unset($item->transactionName);
        return $item;
      });
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request, TransactionsService $transactions_service)
  {
    if (!$this->isAccountOwner($request->user()->id, $request->account_id)) {
      abort(403, 'User does not have access to this transaction.');
    }

    return app('App\Http\Controllers\Api\AccountTransactionsController')
      ->store($request, $request->account_id, new Transaction($request->input()), $transactions_service);
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Transaction  $transaction
   * @return \Illuminate\Http\Response
   */
  public function show(Request $request, Transaction $transaction, TransactionsService $transactions_service)
  {
    if (!$this->isAccountOwner($request->user()->id, $transaction->account_id)) {
      abort(403, 'User does not have access to this transaction.');
    }

    return $transactions_service->fetchTransactionForUser($request, $request->user()->id, $transaction->id);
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
    if (!$this->isAccountOwner($request->user()->id, $transaction->account_id)) {
      abort(403, 'User does not have access to this transaction.');
    }

    return app('App\Http\Controllers\Api\AccountTransactionsController')
      ->update($request, $transaction->account_id, $transaction, $transactions_service);
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Transaction  $transaction
   * @return \Illuminate\Http\Response
   */
  public function destroy(Request $request, Transaction $transaction, AccountsService $accounts_service, TransactionsService $transactions_service)
  {
    if (!$this->isAccountOwner($request->user()->id, $transaction->account_id)) {
      abort(403, 'User does not have access to this transaction.');
    }
    
    $result = $transactions_service->deleteTransaction($transaction);
    if ($result) {
      return response(null,204);
    } else {
      return response()->json(['message' => 'The item was not deleted'], 500);
    }
  }
}
