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
        // Create a complete range of the last 12 months
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i)->format('Y-m');
            $months->put($month, collect());
        }

        // Group the actual data by month
        $groupedData = $collection
            ->makeVisible(['created_at'])
            ->sortBy('created_at')
            ->groupBy(fn($item) => Carbon::create($item->created_at)->format('Y-m'));

        // Merge the actual data into the complete range
        $months = $months->map(function ($emptyCollection, $month) use ($groupedData) {
            return $groupedData->get($month, collect());
        });

        return $months;
    }

    private function groupByCreatedAtLast30Days(Collection $collection): Collection
    {
        // Create a complete range of the last 30 days
        $days = collect();
        for ($i = 29; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i)->format('Y-m-d');
            $days->put($day, collect());
        }

        // Group the actual data by day
        $groupedData = $collection
            ->makeVisible(['created_at'])
            ->sortBy('created_at')
            ->groupBy(fn($item) => Carbon::create($item->created_at)->format('Y-m-d'));

        // Merge the actual data into the complete range
        $days = $days->map(function ($emptyCollection, $day) use ($groupedData) {
            return $groupedData->get($day, collect());
        });

        return $days;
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

        return collect($counts);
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
