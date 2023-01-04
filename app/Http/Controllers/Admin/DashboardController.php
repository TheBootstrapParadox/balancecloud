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
    public function index(Request $request)
    {
        return view('dashboard.index', [
          'users' => [],
          'accounts' => [],
          'transactions' => [],
        ]);
    }

    public function getActionUpdateBalances() {
      $job = new \App\Jobs\ProcessCurrentBalancesJob;
      $job->handle();
      return redirect()->to('/dashboard')->with('message','Balances Updated')->with('alert-class','alert-success');
    }

    public function getAllUsers() {
      return Models\User::all();
    }

    public function getAllAccounts() {
      return Models\Account::all();
    }

    public function getAllTransactions() {
      return Models\Transaction::with('account')->get();
    }
}
