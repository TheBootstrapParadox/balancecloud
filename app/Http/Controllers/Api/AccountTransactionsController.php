<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Transaction;

use Illuminate\Http\Request;

class AccountTransactionsController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request, Account $account)
  {
    $cleared = $request->input('show_cleared') == 'true';
    $min_date = $request->input('min_date');
    $max_date = $request->input('max_date');
    $account = Account::where('owner_id',$request->user()->id)->findOrFail($account->id);
    $skip = $request->input('skip') || 0;
    $take = $request->input('take') || 30;
    $name = $request->input('name');

    $transactions_builder = Transaction::where('account_id',$account->id);

    if ($min_date) {
      $transactions_builder->where('transaction_date','>=',$min_date);
    }
    if ($max_date) {
      $transactions_builder->where('transaction_date','<=',$max_date);
    }

    if ($cleared !== null) {
      if ($cleared === false) {
        $transactions_builder->where('cleared',false);
      }
    }

    if ($name) {
      $transactions_builder->whereHas('transactionName', function ($query) use ($name) {
        return $query->where('name', 'like', "%{$name}%");
      });
    }

    $transactions = $transactions_builder->orderBy('transaction_date','DESC')->get()
    ->map(function($item) {
      $name = $item->transactionName ? $item->transactionName->name : $item->name;
      $item->name = $name;
      unset($item->transactionName);
      return $item;
    });
    return $transactions;
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request, Int $account_id, Transaction $transaction)
  {
    $account = Account::where('owner_id',$request->user()->id)->findOrFail($account_id);
    return Transaction::create($request->all());
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Transaction  $transaction
   * @return \Illuminate\Http\Response
   */
  public function show(Request $request, Int $account_id, Transaction $transaction)
  {
      //
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\Transaction  $transaction
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, Int $account_id, Transaction $transaction)
  {
      //
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Transaction  $transaction
   * @return \Illuminate\Http\Response
   */
  public function destroy(Request $request, Int $account_id, Int $transaction_id)
  {
    // $account = Account::where('owner_id',$equest->user()->id)->findOrFail($account_id);
    // $transaction = Transaction::where('account_id',$account->id)->where('id',$transaction_id)->firstOrFail();
    // return $transaction;
  }
}
