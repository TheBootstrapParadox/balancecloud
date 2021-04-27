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
                ->whereUserId($request->user()->id)
                ->orderBy('name','asc');
        if ($search) {
          $model->where('name', 'like', "%{$search}%");
        } else if ($begins_with) {
          $model->where('name', 'like', "{$begins_with}%");
        }
        return $model->get();
    }
}
