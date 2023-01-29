<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserRole;

use Illuminate\Http\Request;

class DashboardController extends Controller
{

  /**
  * Create a new controller instance.
  *
  * @return void
  */
  public function __construct()
  {
    // $this->middleware('auth:api');
    // $this->middleware('role:admin')->only(['index','show','update','destroy']);
  }

  public function getCounts()
  {
    $users = User::all();
    $users_roles = UserRole::all()
        ->groupBy(fn($user_role) => $user_role->role->name)
        ->map(fn($group) => $group->count());
    $accounts = Account::with('accountType')->get();
    $account_types = $accounts->groupBy('accountType.name')
        ->map(fn($group) => $group->count());
    $transactions = Transaction::all();
    $transaction_types = $transactions->groupBy('type')
        ->map(fn($group) => $group->count());

    $user_counts = [
        'total' => $users->count(),
        'by_role' => $users_roles,
    ];

    $account_counts = [
        'total' => $accounts->count(),
        'by_type' => $account_types,
    ];

    $transaction_counts = [
        'total' => $transactions->count(),
        'by_type' => $transaction_types,
];

    return [
        'users' => $user_counts,
        'accounts' => $account_counts,
        'transactions' => $transaction_counts,
    ];
  }
}
