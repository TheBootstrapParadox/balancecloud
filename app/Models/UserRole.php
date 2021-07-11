<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UserRole extends Pivot
{
  public $incrementing = true;
  protected $fillable = ['user_id','role_id'];
  public $hidden = ['created_at','updated_at'];
}
