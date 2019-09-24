<?php

namespace App\Helpers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;


class WithHelper
{
  public static function build($with, $model) {
    if (!$with) {
      return new $model;
    }  else {
      return $model::with($with);
    }
  }

}
