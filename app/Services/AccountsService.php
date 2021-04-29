<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use App\Helpers\WithHelper;
use App\Models;


class AccountsService {

	public function fetchAllAccounts(Request $request) {
		return WithHelper::build($request->with, Models\Account::class)
			->all();
	}

	public function fetchAllAccountsForUser(Request $request, $user_id) {
		return WithHelper::build($request->with, Models\Account::class)
			->where('owner_id', $user_id)->get();
	}

	public function deleteAccount(Models\Account $account) {
		$account->delete();
		return true;
	}

}
