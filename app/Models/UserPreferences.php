<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserPreferences extends Model
{
  protected $fillable = ['user_id','name','value'];
}
