<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
  use SoftDeletes;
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

	// Relationships

	public function accounts() {
		return $this->belongsTo(Account::class,'account_id','id');
	}

  public function notes() {
    return $this->hasOne(TransactionNote::class);
  }
}
