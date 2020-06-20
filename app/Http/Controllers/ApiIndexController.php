<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApiIndexController extends Controller
{
    public function index() {
      abort(403, "This resource is not available");
    }
}
