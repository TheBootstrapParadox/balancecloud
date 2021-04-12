<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;

use Uuid;

class User extends Authenticatable
{
  use HasApiTokens,Notifiable,SoftDeletes;

  public $incrementing = false;

  protected $fillable = [
    'username', 'name', 'email', 'password'
  ];

  protected $hidden = [
    'email_verified_at', 'password', 'remember_token','api_token','created_at','deleted_at','updated_at'
  ];

  protected $dates = ['deleted_at'];

  // Set default uuid when creating a user
  public static function boot() {
     parent::boot();

     static::creating(function ($instance) {
        $instance->id = Uuid::generate()->string;
     });
  }

  public function findForPassport($identifier)
  {
      return $this->where('username', $identifier)->first();
  }

  public function hasRole($role) {
    foreach ($this->roles as $user_role) {
      if (strtolower($user_role->name) === strtolower($role)) {
        return true;
      }
    }
    return false;
  }

  public function accounts() {
    return $this->hasMany(Account::class,'owner_id','id')->orderBy('order','asc');
  }

  public function roles() {
    return $this->belongsToMany(Role::class, 'user_role')->using(UserRole::class)->withTimestamps();
  }

  public function userPreferences() {
    return $this->hasMany(UserPreference::class);
  }

  public function ipLogs() {
    return $this->hasMany(IpLog::class);
  }
}
