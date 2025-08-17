<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\WithHelper;
use App\Http\Controllers\Controller;
use App\Models\TransactionName;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionNamesController extends Controller
{
    public function __construct()
    {
        // $this->middleware('auth:api');
        // $this->middleware('role:admin')->only(['index','show','update','destroy']);
    }

    /**
     * Display the specified transaction name.
     *
     * @param  \App\Models\TransactionName  $transactionName
     * @return mixed
     */
    public function show(TransactionName $transactionName)
    {
        return WithHelper::build(request()->with, TransactionName::class)->find($transactionName->id);
    }

    /**
     * Update the specified transaction name.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\TransactionName  $transactionName
     * @return mixed
     */
    public function update(Request $request, TransactionName $transactionName)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('transaction_names', 'name')
                    ->where('user_id', $transactionName->user_id)
                    ->ignore($transactionName->id)
            ],
        ]);

        $transactionName->update($request->only(['name']));

        return $transactionName->fresh();
    }
}
