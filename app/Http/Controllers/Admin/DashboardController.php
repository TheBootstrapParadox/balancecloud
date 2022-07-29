<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $users = Models\User::all();
        $accounts = Models\Account::all();
        $transactions = Models\Transaction::with('account')->get();
        return view('dashboard.index', [
          'users' => $users,
          'accounts' => $accounts,
          'transactions' => $transactions,
        ]);
    }

    public function getActionUpdateBalances() {
      $job = new \App\Jobs\ProcessCurrentBalancesJob;
      $job->handle();
      return redirect()->to('/dashboard')->with('message','Balances Updated')->with('alert-class','alert-success');
    }
}
