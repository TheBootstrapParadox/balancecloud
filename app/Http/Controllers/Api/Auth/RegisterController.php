<?php

namespace App\Http\Controllers\Api\Auth;

use App\Helpers\RegisterUser;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;

class RegisterController extends Controller
{
  /*
  |--------------------------------------------------------------------------
  | Register Controller
  |--------------------------------------------------------------------------
  |
  | This controller handles the registration of new users as well as their
  | validation and creation. By default this controller uses a trait to
  | provide this functionality without requiring any additional code.
  |
  */

  use RegistersUsers;

  /**
  * Where to redirect users after registration.
  *
  * @var string
  */
  protected $redirectTo = '/home';

  /**
  * Create a new controller instance.
  *
  * @return void
  */
  public function __construct()
  {
    $this->middleware('guest');
  }

  /**
  * Get a validator for an incoming registration request.
  *
  * @param  array  $data
  * @return \Illuminate\Contracts\Validation\Validator
  */
  protected function validator(array $data)
  {
    return Validator::make($data, [
      'name' => ['string', 'nullable'],
      'email' => ['string', 'nullable', 'email', 'max:255', 'unique:users'],
      'username' => ['required', 'string', 'max:64', 'unique:users'],
      'password' => ['required', 'string', 'min:6'],
    ]);
  }

  /**
  * Create a new user instance after a valid registration.
  *
  * @param  array  $data
  * @return \App\User
  */
  protected function create(Request $request)
  {
    $data = $request->input();
    $validator = $this->validator($data);
    if ($validator->fails()) {
      return response(['message' => 'Your request could not be completed', 'errors' => $validator->errors()],400);
    } else {
      $user = RegisterUser::create($data);
      return $user;
    }
  }
}
