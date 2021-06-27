<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
        if ($user->hasRole('admin')) {
          return [];
        } elseif ($user->hasRole('early_adopter')) {
          $reward = new Reward;
          $reward->id = 0;
          $reward->user_id = $user->id;
          $reward->payload = [
            'created' => 'Because users with Early Adopter status get to use the app without ads.'
          ];
          $reward->created_at = now();
          $reward->updated_at = now();
          return $reward;
        } else {
          return Reward::where('user_id', $user->id)->orderBy('created_at','desc')->get();
        }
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
        if (!$user->hasRole('admin')) {
          $reward = Reward::create([
            'user_id' => $user->id,
            'payload' => $request->payload
          ]);
          return response([
            'title' => 'Thank you!',
            'message' => 'Your ad-free week will end on ' . $reward->expires_at->format('l jS \\of F Y h:i:s A'),
            'reward' => $reward
          ], 201);
        } else {
          return response([
            'title' => 'Thank you!',
            'message' => 'Since you are an admin, you do not get an ad-free week!'
          ], 201);
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Rewards  $rewards
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, Reward $reward)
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
      $reward->delete();
      return response(null,204);
      // return response([
      //   'message' => 'Rewards cannot be deleted'
      // ], 405);
    }
}
