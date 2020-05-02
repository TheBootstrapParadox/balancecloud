<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use App\Services\OldCsvMigrationService;
use App\Services\BalanceService;

class ImportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        abort(response()->json(['message' => 'The Index action is not allowed'], 405));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validation = $request->validate(
          [
            'account_id' => 'integer|required',
            'csv' => 'required|file'
          ]
        );
        $csv = $request->input('csv');
        $account_id = $request->input('account_id');
        $migration = new OldCsvMigrationService;
        $migration->migrateCsv($csv, $account_id);
        $balance = new BalanceService;
        $balance->updateBalanceForAccount($account_id);
        return Account::with(['balance','transactions'])->find($account_id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        abort(response()->json(['message' => 'The Show action is not allowed'], 405));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        abort(response()->json(['message' => 'Not found'], 404));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        abort(response()->json(['message' => 'This resource does not exist'], 404));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        abort(response()->json(['message' => 'This resource does not exist'], 404));
    }
}
