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
        $transactions = Models\Transaction::all();
        return view('dashboard.index', [
          'users' => $users,
          'accounts' => $accounts,
          'transactions' => $transactions,
        ]);
    }
}
