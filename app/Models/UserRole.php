<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class UserRole extends Pivot
{
  public $incrementing = true;
  protected $fillable = ['user_id','role_id'];
  public $hidden = ['created_at','updated_at'];

  public function user() {
    return $this->belongsTo(User::class);
  }

  public function role() {
    return $this->belongsTo(Role::class);
  }
}
