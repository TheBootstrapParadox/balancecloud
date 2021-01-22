<?php

namespace App\Http\Controllers;

use App\Models\Reward;
use App\Models\User;
use Illuminate\Http\Request;

class RewardsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $user = $request->user();
        return Rewards::where('user_id', $user->id)->orderBy('created_at','desc')->get();
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $user = $request->user();
        $reward = Reward::create([
          'user_id' => $user->id,
          'payload' => $request->payload
        ]);

        return response($reward, 201);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Rewards  $rewards
     * @return \Illuminate\Http\Response
     */
    public function show(Reward $reward)
    {
        if ($reward->user_id == $request->user()->id)
        {
          return $reward;
        } else {
          return response([
            'message' => 'A reward with the ID ' . $reward->id . ' was not found.'
          ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Rewards  $rewards
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Reward $reward)
    {
        return response([
          'message' => 'Rewards cannot be updated'
        ], 405);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Rewards  $rewards
     * @return \Illuminate\Http\Response
     */
    public function destroy(Reward $reward)
    {
      return response([
        'message' => 'Rewards cannot be deleted'
      ], 405);
    }
}
