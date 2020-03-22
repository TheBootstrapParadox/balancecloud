<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountType extends Model
{
  use Softdeletes;
  protected $fillable = ['name'];
  protected $hidden = ['created_at','updated_at','deleted_at'];
  protected $dates = ['deleted_at'];
}
