<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{

    public function __construct()
    {
    // $this->middleware('auth:api');
    // $this->middleware('role:admin')->only(['index','show','update','destroy']);
    }

    public function index(Request $request)
    {
        return User::orderBy('username')
            ->get()
            ->makeVisible('created_at');
    }

    public function store(Request $request)
    {
        return User::create($request->input());
    }

    public function show(User $user)
    {
        return $user;
    }

    public function update(Request $request, User $user)
    {
        //
    }

    public function destroy(User $user)
    {
        return $user->delete();
    }
}
