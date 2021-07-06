<?php

namespace App\Http\Controllers\Api;

use App\Helpers\WithHelper;
use App\Http\Controllers\Controller;
use App\Models\TransactionName;
use App\Services\TransactionNamesService;

use Illuminate\Http\Request;

class TransactionNamesMergeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        abort(405);
    }

    public function store(Request $request)
    {
        abort(405);
    }
    
    public function update(Request $request, TransactionNamesService $service, String $transaction_id)
    {
        $transaction_name_ids_to_merge = $request->transaction_name_ids;
        $result = $service->moveTransactionNamesTo($transaction_id, $transaction_name_ids_to_merge);
        if ($result) {
            return $result;
        }
    }

    public function delete(Request $request)
    {
        abort(405);
    }

}
