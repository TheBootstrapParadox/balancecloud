<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\AccountNotFoundException;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Transaction;

use Illuminate\Http\Request;

use Exception;
use TransactionsService;

class TransactionsController extends Controller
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
    public function index(Request $request)
    {
        return $this->service
            ->fetchAllTransactionsForUser($request->with, $request->input(), $request->user()->id)
            ->map(function ($item) {
                $name = $item->transactionName ? $item->transactionName->name : $item->name;
                $item->name = $name;
                unset($item->transactionName);
                return $item;
            });
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $account_id = $request->account_id;
        if (!$this->isAccountOwner($request->user()->id, $account_id)) {
            abort(403, 'User does not have access to this transaction.');
        }

        return app('App\Http\Controllers\Api\AccountTransactionsController')
            ->store($request, $account_id, new Transaction($request->input()), $this->service);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Transaction $transaction)
    {
        if (!$this->isAccountOwner($request->user()->id, $transaction->account_id)) {
            abort(403, 'User does not have access to this transaction.');
        }

        return $this->service->fetchTransactionForUser($request, $request->user()->id, $transaction->id);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Transaction $transaction)
    {
        if (!$this->isAccountOwner($request->user()->id, $transaction->account_id)) {
            abort(403, 'User does not have access to this transaction.');
        }

        return app('App\Http\Controllers\Api\AccountTransactionsController')
            ->update($request, $transaction->account_id, $transaction);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Transaction  $transaction
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, Transaction $transaction)
    {
        if (!$this->isAccountOwner($request->user()->id, $transaction->account_id)) {
            abort(403, 'User does not have access to this transaction.');
        }

        $result = $this->service->deleteTransaction($transaction);
        if ($result) {
            return response(null, 204);
        } else {
            return response()->json(['message' => 'The item was not deleted'], 500);
        }
    }
}
