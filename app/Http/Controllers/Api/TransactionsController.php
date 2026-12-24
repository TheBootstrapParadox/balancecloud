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

    // A record the user does not own answers exactly like a missing one (BAL-52).
    private function ownedTransactionOr404(Request $request, Transaction $transaction): void
    {
        $owns = Account::where('id', $transaction->account_id)
            ->where('owner_id', $request->user()->id)
            ->exists();
        if (!$owns) {
            abort(404, 'Transaction not found.');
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
        [$transaction, $created] = $this->service->storeForUser(
            (string) $request->user()->id,
            (string) $request->input('account_id'),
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
    public function show(Request $request, Transaction $transaction)
    {
        $this->ownedTransactionOr404($request, $transaction);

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
        $this->ownedTransactionOr404($request, $transaction);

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
        $this->ownedTransactionOr404($request, $transaction);

        $result = $this->service->deleteTransaction($transaction);
        if ($result) {
            return response(null, 204);
        } else {
            return response()->json(['message' => 'The item was not deleted'], 500);
        }
    }
}
