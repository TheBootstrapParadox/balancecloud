<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Uuid;

class Account extends Model
{
  use Softdeletes;
  public $incrementing = false;
  protected $fillable = ['owner_id','name','account_type_id','starting_balance','order'];
  protected $hidden = ['owner_id','created_at','updated_at','deleted_at'];
  protected $dates = ['deleted_at'];
  protected $attributes = [
    'order' => 1
  ];

  // Set default uuid when creating a user
  public static function boot() {
     parent::boot();

     static::creating(function ($instance) {
        $instance->id = Uuid::generate()->string;
     });
  }

  // Relationships

  public function owner() {
    return $this->belongsTo(User::class);
  }

  public function accountType() {
    return $this->belongsTo(AccountType::class);
  }

  public function transactions() {
    return $this->hasMany(Transaction::class)->orderBy('transaction_date','desc');
  }

	public function balance() {
		return $this->hasOne(CurrentBalance::class);
	}
}
