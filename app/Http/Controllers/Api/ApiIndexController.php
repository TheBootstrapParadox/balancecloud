<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class ApiIndexController extends Controller
{
    public function index() {
      abort(403, "This resource is not available");
    }
}
