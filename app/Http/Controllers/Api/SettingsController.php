<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserPreference;

use Illuminate\Http\Request;
use Log;

class SettingsController extends Controller
{
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function index(Request $request)
  {
    $response = [
      'user' => $request->user()
    ];
    UserPreference::whereUserId($request->user()->id)->get()->each(function($item) use (&$response){
      $response[$item['key']] = $item['value'];
    });

    return $response;
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request, $key)
  {
    if ($request->value != null) {
      Log::debug("updating user_preference for user_id:{$request->user()->id}: {$key} = {$request->value}");
      $preference = UserPreference::where([
        'user_id' => $request->user()->id,
        'key' => $key,
      ])->first();
      Log::debug($preference);
      $preference->value = $request->value;
      $preference->save();
    } else {
      $setting = UserPreference::where('user_id',$request->user()->id)->where('key',$key)->delete();
      // if ($setting) $setting->delete();
      return response(null,204);
    }
    return $this->show($request, $key);
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show(Request $request, $key)
  {
    $preference = UserPreference::firstOrNew([
      'user_id' => $request->user()->id,
      'key' => $key
    ]);
    if (!$preference->value) {
      abort(404, 'not found');
    } else {
      return $preference;
    }
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update(Request $request, $id)
  {
    $preference = UserPreference::where('user_id', $request->user()->id)
      ->where('key', $id)
      ->firstOrFail();
    $value = $request->input('value');
    if ($preference && $value === null) {
      $preference->delete();
    } else {
      $preference->value = $request->input('value');
      $preference->save();
    }
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($id)
  {
    //
  }
}
