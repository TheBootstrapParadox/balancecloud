<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reward;
use App\Models\User;

use Illuminate\Http\Request;
use Log;

class AdController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        Log::debug($request->all());
        $user = User::findOrFail($request->user_id);
        if (!$user->hasRole('admin')) {
            Reward::create([
                'user_id' => $user->id,
                'payload' => $request->all()
            ]);
        }
        return ['message' => 'success'];
    }
}
