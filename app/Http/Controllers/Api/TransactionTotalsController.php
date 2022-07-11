<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\AccountNotFoundException;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Transaction;

use Illuminate\Http\Request;

use Exception;
use TransactionsService;

use Log;

class TransactionTotalsController extends Controller
{

    public function __construct(TransactionsService $transactions_service)
    {
        $this->service = $transactions_service;
    }

    private function isAccountOwner($user_id, $account_id)
    {
        try {
            return Account::where('id', $account_id)->first()->owner_id === $user_id;
        } catch (Exception $e) {
            throw new AccountNotFoundException($account_id, true);
        }
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, Account $account)
    {
        $year = date('Y');
        $month = date('m');
        $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, date('Y'));
        $min_date = $request->min_date ?? "{$year}-{$month}-01T12:00:00Z";
        $max_date = $request->max_date ?? "{$year}-{$month}-{$days_in_month}T12:00:00Z";

        $params = array_merge($request->input(), [
            'min_date' => $min_date,
            'max_date' => $max_date,
            'account_id' => $account->id,
        ]);

        $earliest_transaction = Transaction::query()
            ->where('account_id', $account->id)
            ->orderBy('transaction_date', 'asc')
            ->first();

        $latest_transaction = Transaction::query()
            ->where('account_id', $account->id)
            ->orderBy('transaction_date', 'desc')
            ->first();


        return response($this->service
            ->fetchAllTransactionsForUser($request->with, $params, $request->user()->id)
            ->map(function ($item) {
                $name = $item->transactionName ? $item->transactionName->name : $item->name;
                $item->name = $name;
                unset($item->transactionName);
                return $item;
            })->sortBy('name')->sortBy('transaction_date')->groupBy('name')->map(function($group, $name) {
                return [
                    'name' => $name,
                    'amount' => round(
                        $group->sum(function($transaction) {
                            Log::debug(
                                $transaction->name
                                . "\t"
                                . $transaction->amount * ($transaction->type === 'withdrawal' ? -1 : 1)
                                . "\t"
                                . $transaction->transaction_date
                            );
                            return $transaction->amount * ($transaction->type === 'withdrawal' ? -1 : 1);
                        }
                    ), 2)
                ];
            })->values())
                ->header('x-earliest-transaction', $earliest_transaction->transaction_date)
                ->header('x-latest-transaction', $latest_transaction->transaction_date);
    }
}
