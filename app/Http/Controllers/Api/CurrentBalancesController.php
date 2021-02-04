<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CurrentBalance;

use Illuminate\Http\Request;

class CurrentBalancesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return null;
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\CurrentBalance  $currentBalance
     * @return \Illuminate\Http\Response
     */
    public function show(CurrentBalance $currentBalance)
    {
        //
    }

}
