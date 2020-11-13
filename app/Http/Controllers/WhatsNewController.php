<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WhatsNew;

class WhatsNewController extends Controller
{
  public function index() {
    return WhatsNew::orderBy('created_at','desc')->get();
  }
}
