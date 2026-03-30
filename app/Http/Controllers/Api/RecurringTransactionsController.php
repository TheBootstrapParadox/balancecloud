<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\RecurringTransaction;
use App\Services\RecurringTransactionsService;
use Illuminate\Http\Request;

class RecurringTransactionsController extends Controller
{

    private function isAccountOwner($user_id, $account_id) {
        return Account::where('id', $account_id)->where('owner_id', $user_id)->exists();
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request, RecurringTransactionsService $service)
    {
        return $service->fetchRecurringTransactionsForUser($request->user()->id)
            ->map(function($item) {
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
    public function store(Request $request, RecurringTransactionsService $service)
    {
        if (!$this->isAccountOwner($request->user()->id, $request->account_id)) {
            abort(403, 'User does not have access to this account.');
        }

        $new_recurring_transaction = new RecurringTransaction($request->input());
        return $service->addRecurringTransaction($new_recurring_transaction);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, RecurringTransaction $recurring_transaction)
    {
        if (!$this->isAccountOwner($request->user()->id, $recurring_transaction->account_id)) {
            abort(403, 'User does not have access to this account.');
        }

        return $recurring_transaction;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, RecurringTransaction $recurring_transaction, RecurringTransactionsService $service)
    {
        if (!$this->isAccountOwner($request->user()->id, $recurring_transaction->account_id)) {
            abort(403, 'User does not have access to this account.');
        }

        return $service->updateRecurringTransaction($recurring_transaction, $request->input());
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, RecurringTransaction $recurring_transaction, RecurringTransactionsService $service)
    {
        if (!$this->isAccountOwner($request->user()->id, $recurring_transaction->account_id)) {
            abort(403, 'User does not have access to this account.');
        }

        return $service->deleteRecurringTransaction($recurring_transaction);
    }
}
