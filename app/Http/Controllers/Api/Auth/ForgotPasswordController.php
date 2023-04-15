<?php

namespace App\Http\Controllers\Api\Auth;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

class ForgotPasswordController extends Controller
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

    use SendsPasswordResetEmails;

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
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\User
     */
    protected function create(Request $request)
    {
        if (!$request->email) {
            $username = $request->username;
            $user = User::where('username', $username)->firstOrFail();
            if (!$user->email) {
                abort(400, 'User does not have an email address.');
            }

            $request->merge([
                'email' => $user->email
            ]);
        }
        if (env('APP_ENV') !== 'local') {
            return $this->sendResetLinkEmail($request);
        }

        $broker = $this->broker();
        $user = $broker->getUser($request->toArray());
        $token = $broker->createToken($user);
        return response([
            'url' => env('APP_URL') . '/password/reset/' . $token . '?email=' . urlencode($user->email)
        ], 201);
    }
}
