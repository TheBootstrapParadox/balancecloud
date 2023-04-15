<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Hash;

class ChangePasswordController extends Controller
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

    protected function index()
    {
        abort(405, "There is no way to retrieve your password.");
    }

    protected function update(Request $request, string $user_id)
    {
        $user = $request->user();
        if ($user->id !== $user_id) {
            abort(404, 'User not found');
        }

        $user->password = Hash::make($request->password);
        $user->save();
        return response(['message' => "User's password has been changed."], 202);
    }
}
