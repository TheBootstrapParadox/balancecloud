<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class ApiTokenController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        // $this->middleware('guest:api')->only(['authenticateUser']);
    }

    public function authenticateUser(Request $request) {
        if ($this->attemptLogin($request)) {
            $user = User::where(['email'=>$request->get('email')])->firstOrFail();
            $token = $this->getNewToken($user);
            return [
                'api_token' => $token
            ];
        } else {
            return abort(401, "Invalid Credentials");
        }

    }

    public function getNewToken(User $user) {
        $token = Str::random(60);
        $user->forceFill([
            'api_token' => !env('APP_DEBUG',FALSE) ? hash('sha256', $token) : $token
        ])->save();
        return $token;
    }

    public function update(Request $request)
    {
        $token = Str::random(60);

        $request->user()->forceFill([
            'api_token' => hash('sha256', $token),
        ])->save();

        return ['token' => $token];
    }
}
