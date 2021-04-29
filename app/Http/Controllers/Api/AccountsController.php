<?php

namespace App\Http\Controllers\Api;

use App\Helpers\WithHelper;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\CurrentBalance;
use App\Services\BalanceService;

use Illuminate\Http\Request;

use AccountsService;

class AccountsController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request, AccountsService $accounts_service)
  {
    return $accounts_service->fetchAllAccountsForUser($request, $request->user()->id);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $account_info = $request->all();
    $account_info['owner_id'] = $request->user()->id;
    $account = Account::create($account_info);
    CurrentBalance::create([
      'account_id' => $account->id,
      'amount' => 0
    ]);

    return $account;
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\Account  $account
   * @return \Illuminate\Http\Response
   */
  public function show($account_id, Request $request)
  {
    return WithHelper::build($request->with, Account::class)->whereId($account_id)->first();
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\Account  $account
   * @return \Illuminate\Http\Response
   */
  public function update(BalanceService $service, Request $request, Account $account)
  {
    $account->name = $request->input('name');
    $account->account_type_id = $request->input('account_type_id');
    $account->starting_balance = $request->input('starting_balance');
    $account->save();
    $service->updateBalanceForAccount($account->id);
    return $account;
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\Account  $account
   * @return \Illuminate\Http\Response
   */
  public function destroy(Request $request, AccountsService $accounts_service, Account $account)
  {
    $account = $accounts_service->fetchAllAccountsForUser($request, $request->user()->id)->firstWhere('id', $account->id);
    if (!$account) {
      abort(403, 'User does not have access to this account.');
    }
    $result = $accounts_service->deleteAccount($account);
    if ($result) {
      return response(null,204);
    } else {
      return response()->json(['message' => 'The item was not deleted'], 500);
    }
  }
}
