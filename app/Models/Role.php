<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
  protected $fillable = ['name'];
  protected $hidden = [
      'email_verified_at','password', 'remember_token','api_token','created_at','deleted_at','updated_at'
  ];

  public function users() {
    return  $this->belongsToMany(User::class,'user_role')->using(UserRole::class)->withTimestamps();
  }

}
