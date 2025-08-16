<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\WithHelper;
use App\Helpers\RegisterUser;
use App\Models\User;
use App\Services\AccountsService;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Log;

class UsersController extends Controller
{

  /**
  * Create a new controller instance.
  *
  * @return void
  */
  public function __construct()
  {
    $this->middleware('auth:api')->except(['store','destroy']);
    $this->middleware('role:admin')->only(['index','show','update','destroy']);
  }
  /**
  * Display a listing of the resource.
  *
  * @return \Illuminate\Http\Response
  */
  public function index(Request $request)
  {

    return WithHelper::build($request->with, User::class)->get();
  }

  /**
  * Show the form for creating a new resource.
  *
  * @return \Illuminate\Http\Response
  */
  public function create(Request $request)
  {
    abort(400);
  }

  /**
  * Store a newly created resource in storage.
  *
  * @param  \Illuminate\Http\Request  $request
  * @return \Illuminate\Http\Response
  */
  public function store(Request $request)
  {
    $validated = $request->validate([
      'username' => 'required|unique:users',
      'password' => 'required'
    ]);
    $user = $request->all();
    return RegisterUser::create($user);
  }

  /**
  * Display the specified resource.
  *
  * @param  \App\Models\User  $user
  * @return \Illuminate\Http\Response
  */
  public function show(User $user)
  {
    return WithHelper::build(request()->with, User::class)->find($user->id);
  }

  /**
  * Update the specified resource in storage.
  *
  * @param  \Illuminate\Http\Request  $request
  * @param  \App\Models\User  $user
  * @return \Illuminate\Http\Response
  */
  public function update(Request $request, User $user)
  {
    switch($request->method()) {
        case 'PUT':
            $user->name = $request->name;
            $user->email = $request->email;
            $user->save();
            break;
        case 'PATCH':
            foreach($request->all() as $key => $value) {
                if ($key == 'username' || $key == 'password') {
                    //continue;
                } else {
                    Log::info($key . ' = ' . $value);
                    $user->update([$key => $value]);
                }
            }
            break;
    }
    return $user;
  }

  /**
  * Remove the specified resource from storage.
  *
  * @param  \App\Models\User  $user
  * @return \Illuminate\Http\Response
  */
  public function destroy(User $user)
  {
    return $user->delete() ? response(null, 204) : abort(500, "There was an error deleting this user.");
  }

  /**
  * Return current user
  */
  public function me(Request $request) {
    $user = User::with(['accounts','roles'])->find($request->user()->id);

    if ($user->hasRole('early_adopter')) {
      $user->reward = now()->add(1,'years');
    } else {
      $user->load('reward');
    }

    return $user;
  }

  /**
  * Delete current user
  */
  public function deleteMe(Request $request) {
    $user = User::with(['accounts','roles'])->find($request->user()->id);

    return $user->delete() ? response(null, 204) : abort(500, "There was an error deleting this user.");
  }

  /**
   * Edit current user
   */
  public function updateCurrentUser(Request $request, AccountsService $accounts_service) {
    $user = $request->user();
    if ($request->has('name')) $user->name = $request->input('name');
    if ($request->has('email')) $user->email = $request->input('email');
    if ($request->has('username')) abort (400, 'Cannot change username');
    $user->save();
    return $user;
  }
}
