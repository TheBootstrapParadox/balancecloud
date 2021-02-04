<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
  protected $primaryKey = null;
  public $incrementing = false;
  protected $fillable = ['user_id','key','value'];
  // protected $hidden = ['created_at','user_id','updated_at'];
  protected $visible = ['key','value'];
}
