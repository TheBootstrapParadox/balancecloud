<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Helpers\WithHelper;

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
  * Show the form for creating a new resource.
  *
  * @return \Illuminate\Http\Response
  */
  public function create()
  {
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
    return Account::create($account_info);
  }

  /**
  * Display the specified resource.
  *
  * @param  \App\Models\Account  $account
  * @return \Illuminate\Http\Response
  */
  public function show(Account $account)
  {
    return $account;
  }

  /**
  * Show the form for editing the specified resource.
  *
  * @param  \App\Models\Account  $account
  * @return \Illuminate\Http\Response
  */
  public function edit(Account $account)
  {
    //
  }

  /**
  * Update the specified resource in storage.
  *
  * @param  \Illuminate\Http\Request  $request
  * @param  \App\Models\Account  $account
  * @return \Illuminate\Http\Response
  */
  public function update(Request $request, Account $account)
  {
    //
  }

  /**
  * Remove the specified resource from storage.
  *
  * @param  \App\Models\Account  $account
  * @return \Illuminate\Http\Response
  */
  public function destroy(Account $account)
  {
    //
  }
}
