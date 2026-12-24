<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

use TransactionsService;

class MultipleTransactionsController extends Controller
{

    private $transactionsService;

    public function __construct(TransactionsService $transactions_service) {
        $this->transactionsService = $transactions_service;
    }

    private function isAccountOwner($user_id, $account_id) {
        return Account::where('id', $account_id)->first()->owner_id == $user_id;
    }

    public function storeMultiple(Request $request, TransactionsService $transactions_service)
    {
        $user_id = (string) $request->user()->id;
        $transactions = collect($request->input());

        // All or nothing: a refused item leaves the earlier items of this batch unwritten.
        $completed_transactions = DB::transaction(function () use ($transactions, $user_id, $transactions_service) {
            return $transactions->map(function ($transaction) use ($user_id, $transactions_service) {
                if (!is_array($transaction)) {
                    throw ValidationException::withMessages(['transactions' => ['Each transaction must be an object.']]);
                }
                [$saved] = $transactions_service->storeForUser(
                    $user_id,
                    (string) ($transaction['account_id'] ?? ''),
                    $transaction
                );
                return $saved;
            })->values()->all();
        });

        return response($completed_transactions);
    }

}
