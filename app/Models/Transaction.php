<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Uuid;
use Carbon\Carbon;

class Transaction extends Model
{
  use SoftDeletes;
  public $incrementing = false;
  protected $fillable = [
    'account_id',
    'recurring_transaction_id',
    'type',
    'transaction_date',
    'name',
    'transaction_name_id',
    'amount',
    'cleared'
  ];
  protected $hidden = ['account_id','created_at','updated_at','deleted_at'];
  protected $dates = ['deleted_at'];
	protected $casts = [
    // 'transaction_date' => 'date',
		'cleared' => 'boolean'
	];
  protected $with = ['transactionName'];
  // Set default uuid when creating a transaction
  public static function boot() {
     parent::boot();

     static::creating(function ($instance) {
        $instance->id = Uuid::generate()->string;
     });
  }

  // Relationships

  public function transactionName() {
    return $this->belongsTo(TransactionName::class);
  }

	public function account() {
		return $this->belongsTo(Account::class);
	}

  public function notes() {
    return $this->hasOne(TransactionNote::class);
  }

  public function getTransactionDateStringAttribute() {
    $c = new Carbon($this->transaction_date);
    return $c->toDayDateTimeString();
  }
}
