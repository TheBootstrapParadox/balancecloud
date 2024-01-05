<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
  protected $fillable = ['name'];
  protected $hidden = [
      'created_at','updated_at', 'pivot', 'allowed_scope',
  ];

  protected $casts = [
    'isActive' => 'boolean',
  ];

  public function users() {
    return  $this->belongsToMany(User::class,'user_role')->using(UserRole::class)->withTimestamps();
  }

}
