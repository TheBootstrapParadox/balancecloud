<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
  protected $primaryKey = null;
  public $incrementing = false;
  protected $fillable = ['user_id','key','value'];
}
