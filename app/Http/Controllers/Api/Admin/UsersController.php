<?php

namespace App\Http\Controllers\Api\Admin;

use App\Helpers\WithHelper;
use App\Http\Controllers\Controller;
use App\Helpers\SearchHelper;
use App\Helpers\PaginationHelper;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller {

    public function __construct() {
        // $this->middleware('auth:api');
        // $this->middleware('role:admin')->only(['index','show','update','destroy']);
    }

    public function index(Request $request) {
        // Combined search and pagination (Recommended approach)
        $paginated = PaginationHelper::searchAndPaginate(
            User::class,
            $request,
            [
                'searchable_fields' => ['username', 'name', 'email'],
                'filterable_fields' => ['status', 'role']
            ],
            ['size' => 15]
        );

        // Make created_at visible on results
        $paginated->getCollection()->transform(function ($user) {
            return $user->makeVisible('created_at');
        });

        return $paginated;
    }

    public function store(Request $request) {
        return User::create($request->input());
    }

    public function show(User $user) {
        return WithHelper::build(request()->with, User::class)->find($user->id);
    }

    public function update(Request $request, User $user) {
        $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only(['username', 'name', 'email']));

        return $user->fresh();
    }

    public function destroy(User $user) {
        return $user->delete();
    }
}
