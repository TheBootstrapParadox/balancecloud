<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AccountType;

use Illuminate\Http\Request;

class AccountTypesController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    return AccountType::all();
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    abort(403);
  }

  /**
   * Display the specified resource.
   *
   * @param  \App\Models\AccountType  $account_type
   * @return \Illuminate\Http\Response
   */
  public function show(Request $request, AccountType $account_type)
  {
    return $account_type;
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \App\Models\AccountType  $account_type
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, AccountType $account_type)
  {
    abort(403);
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\Models\AccountType  $account_type
   * @return \Illuminate\Http\Response
   */
  public function destroy(AccountType $account_type)
  {
    abort(403);
  }
}
