<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Uuid;

class Transaction extends Model
{
  use SoftDeletes;
  public $incrementing = false;
  protected $fillable = [
    'account_id',
    'type',
    'transaction_date',
    'name',
    'amount',
    'notes',
    'cleared',
    'repeats'
  ];
  protected $hidden = ['account_id','created_at','updated_at','deleted_at'];
  protected $dates = ['deleted_at'];
	protected $casts = [
		'cleared' => 'boolean'
	];
  // Set default uuid when creating a user
  public static function boot() {
     parent::boot();

     static::creating(function ($instance) {
        $instance->id = Uuid::generate()->string;
     });
  }

  // Relationships

	public function accounts() {
		return $this->belongsTo(Account::class,'account_id','id');
	}

  public function notes() {
    return $this->hasOne(TransactionNote::class);
  }
}
