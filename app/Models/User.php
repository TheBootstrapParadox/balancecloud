<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Passport\HasApiTokens;

use Uuid;
use Carbon\Carbon;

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

  public function latestTransaction() {
   $latest = $this->transactions->first();
   if ($latest) {
     return $latest->created_at;
   } else {
     return null;
   }
  }

  public function scopeRecentActivity($query) {
    $query->orderByDesc(
      Transaction::select('transactions.created_at')
        ->join('accounts','accounts.id','=','transactions.account_id')
        ->whereColumn('accounts.owner_id','=','users.id')
        ->orderByDesc('transactions.created_at')
        ->take(1)
    );
  }

  public function accounts() {
    return $this->hasMany(Account::class,'owner_id','id')->orderBy('order','asc');
  }

  public function transactions() {
    return $this->hasManyThrough(Transaction::class, Account::class,'owner_id','account_id')->orderBy('transaction_date','desc');
  }

  public function deposits() {
    return $this->hasManyThrough(Transaction::class, Account::class,'owner_id','account_id')->where('transactions.type','deposit')->orderBy('transactions.transaction_date','desc');
  }

  public function withdrawals() {
    return $this->hasManyThrough(Transaction::class, Account::class,'owner_id','account_id')->where('transactions.type','withdrawal')->orderBy('transactions.transaction_date','desc');
  }

  public function roles() {
    return $this->belongsToMany(Role::class, 'user_role')->using(UserRole::class)->withTimestamps();
  }

  public function userPreferences() {
    return $this->hasMany(UserPreference::class);
  }

  public function reward() {
    return $this->hasOne(Reward::class)->where('created_at','>=',Carbon::now()->subtract(1,'week'))->latest()->take(1);
  }

  public function ipLogs() {
    return $this->hasMany(IpLog::class);
  }
}
