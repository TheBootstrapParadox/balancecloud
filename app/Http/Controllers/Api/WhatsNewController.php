<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhatsNew;

class WhatsNewController extends Controller
{
  public function index(Request $request) {
    return WhatsNew::orderBy('created_at','desc')->get();
  }
}
