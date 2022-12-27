<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Helpers\WithHelper;
use App\Models\TransactionName;

use Illuminate\Http\Request;

class TransactionNamesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request) {
        $search = $request->input('search');
        $begins_with = $request->input('begins_with');
        $model = WithHelper::build($request->with, TransactionName::class)
            ->whereUserId($request->user()->id);

        if ($search) {
            $model->where('name', 'like', "%{$search}%");
        } else if ($begins_with) {
            $model->where('name', 'like', "{$begins_with}%");
        }
        if ($request->take) {
            $model->take($request->take);
        }
        if ($request->skip) {
            $model->skip($request->skip);
        }

        return $model
            ->orderByDesc('updated_at')
            ->get()
            ->values();
    }

    public function show(Request $request, String $id) {
      return WithHelper::build($request->with, TransactionName::class)
          ->whereUserId($request->user()->id)->find($id);
    }
}
