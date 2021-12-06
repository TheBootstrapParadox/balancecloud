<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class ApiIndexController extends Controller
{
    public function index(Request $request) {
      return $request->path();
      abort(403, "This resource is not available");
    }
}
