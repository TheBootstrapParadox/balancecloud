<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Accounts extends Model
{
  use Softdeletes;
    //
  protected $fillable = ['owner_id','name'];
  protected $dates = ['deleted_at'];
}
