<?php

namespace App\Http\Middleware;

use Closure;

class With
{
  public function handle($request, Closure $next, $guard = null)
  {
    $with = explode(',',$request->input('with'));
    if (sizeof($with) > 0 && $with[0] != '')
      $request->with = $with;
    $response = $next($request);
    return $response;
  }}
