<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Transaction;
use App\Models\TransactionNote;

use Illuminate\Http\Request;
use Illuminate\Support\Arr;

use TransactionsService;

class AccountTransactionsController extends Controller
{

    private $transactionsService;

    public function __construct(TransactionsService $transactions_service)
    {
        $this->transactionsService = $transactions_service;
    }

    public function index(Request $request, Account $account)
    {
        $account = Account::where('owner_id', $request->user()->id)->findOrFail($account->id);
        $search = $request->input();
        $search['account_id'] = $account->id;

        $transactions = $this->transactionsService
            ->fetchAllTransactionsForUser($request->with, $search, $request->user()->id)
            ->map(function ($item) {
                $name = $item->transactionName ? $item->transactionName->name : $item->name;
                $item->name = $name;
                unset($item->transactionName);
                return $item;
            });

        return response($transactions)->header('Tranasctions-Count', $transactions->count());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, string $account_id)
    {
        [$transaction, $created] = $this->transactionsService->storeForUser(
            (string) $request->user()->id,
            $account_id,
            $request->input()
        );

        return response()->json($transaction, $created ? 201 : 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, string $account_id, Transaction $transaction)
    {
        $account = Account::where('owner_id', $request->user()->id)
            ->where('id', $transaction->account_id)
            ->findOrFail($account_id);
        if (!$transaction) {
            abort(404, 'Transaction not found');
        }
        return $transaction;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, string $account_id, Transaction $transaction)
    {
        $user_id = (string) $request->user()->id;
        // A record the user does not own answers like a missing one (BAL-52).
        $account = Account::where('owner_id', $user_id)->whereKey($transaction->account_id)->first();
        if (!$account) {
            abort(404, 'Transaction not found.');
        }

        $input = Arr::only($request->input(), array_merge(TransactionsService::CLIENT_FIELDS, ['notes']));
        if (array_key_exists('account_id', $input) && (string) $input['account_id'] !== $account->id) {
            // A move is allowed only into another account of the same user.
            $owns_target = Account::where('owner_id', $user_id)->whereKey($input['account_id'])->exists();
            if (!$owns_target) {
                abort(404, 'Account not found.');
            }
        }
        $input['id'] = $transaction->id;

        return $this->transactionsService->updateTransaction($transaction, $input);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, string $account_id, int $transaction_id)
    {
        // $account = Account::where('owner_id',$equest->user()->id)->findOrFail($account_id);
        // $transaction = Transaction::where('account_id',$account->id)->where('id',$transaction_id)->firstOrFail();
        // return $transaction;
    }
}
