<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserRole;

use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Carbon\Carbon;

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

    private function groupByCreatedAtLast12Months(Collection $collection): Collection
    {
    return $collection
    ->makeVisible(['created_at'])
    ->sortBy('created_at')
    ->groupBy(fn($user) => Carbon::create($user->created_at)->format('Y-m'))
    ->take(-12);
    }

    private function groupByCreatedAtLast30Days(Collection $collection): Collection
    {
    return $collection
    ->makeVisible(['created_at'])
    ->sortBy('created_at')
    ->groupBy(fn($user) => Carbon::create($user->created_at)->format('Y-m-d'))
    ->take(-30);
    }

    public function getMainCounts(): Collection|array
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

    public function getNewUsersByMonth(): Collection
    {
    return $this->groupByCreatedAtLast12Months(
            User::where('created_at', '>', Carbon::now()->subtract('year', 1))
            ->get()
    )->map(fn($group) => $group->count());
    }

    public function getTransactionsByMonth()
    {
    return $this->groupByCreatedAtLast12Months(
            Transaction::where('created_at', '>', Carbon::now()->subtract('year', 1))
            ->get()
    )->map(fn($group) => $group->count());
    }

    public function getTransactionsByDay(): Collection
    {
    return $this->groupByCreatedAtLast30Days(
            Transaction::where('created_at', '>', Carbon::now()->subtract('day', 30))
            ->get()
    )->map(fn($group) => $group->count());
    }

    public function getDailyUsers(): Collection
    {
    return $this->groupByCreatedAtLast30Days(
        Transaction::where('created_at', '>', Carbon::now()->subtract('day', 30))->get()
    )->map(
        fn($group) => $group->groupBy('account.owner.username')
    )->map(fn($group) => $group->count());
    }

    public function getAccountsPerUser(): Collection
    {
    $user_accounts = User::whereNull('deleted_at')->get();
    $counts = $user_accounts
        ->map(fn($user) => ['id' => $user->id, 'count' => $user->accounts->count()])
        ->reduce(
            function ($carry, $user_accounts) {
                $single_count = $user_accounts['count'];
                if (array_key_exists((string) $single_count, $carry)) {
                    $carry[(string) $single_count]++;
                } else {
                    $carry[(string) $single_count] = 1;
                };
                return $carry;
            },
            []
        );

        return collect([
            'user_accounts' => $user_accounts,
            'counts' => $counts
        ]);
    }

    public function getTransactionsByType(): Collection
    {
        return $this->groupByCreatedAtLast12Months(
            Transaction::where('created_at', '>', Carbon::now()->subtract('month', 12))
            ->get()
        )->map(function($group) {
            return $group->reduce(function($carry, $transaction) {
                if ($transaction->type === 'withdrawal') $carry['withdrawal']++;
                else $carry['deposit']++;
                return $carry;
            }, [
                'deposit' => 0,
                'withdrawal' => 0,
            ]);
        });
    }
}
