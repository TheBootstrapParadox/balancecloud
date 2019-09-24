<?php

namespace App\Http\Controllers;

use App\Helpers\WithHelper;
use App\Models\Account;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{

  /**
  * Create a new controller instance.
  *
  * @return void
  */
  public function __construct()
  {
    $this->middleware('auth:api')->except(['store']);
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
      'email' => 'required|unique:users,email|email',
      'password' => 'required'
    ]);
    $user = $request->all();
    $user['password'] = bcrypt($user['password']);
    $user = User::create($user);
    $user->roles()->attach([Role::where('name','user')->first()->id]);

    $account = Account::create([
      'owner_id' => $user->id,
      'name' => 'Main'
    ]);

    return [
       'user' => User::with('account')->find($user->id)
    ];


    return $user;
  }

  /**
  * Display the specified resource.
  *
  * @param  \App\Models\User  $user
  * @return \Illuminate\Http\Response
  */
  public function show(User $user)
  {
    return $user;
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
    return $request->user();
  }
}
