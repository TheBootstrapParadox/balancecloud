<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WhatsNew;

class WhatsNewController extends Controller
{
  public function index(Request $request) {
    $query = WhatsNew::orderBy('created_at','desc');
    if ($request->type) $query->where('version_type', $request->type);
    if ($request->version_type) $query->where('version_type', $request->version_type);
    return $query->get();
  }
}
