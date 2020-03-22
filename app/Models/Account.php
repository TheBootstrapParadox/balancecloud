<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
  use Softdeletes;
  protected $fillable = ['owner_id','name','account_type_id'];
  protected $hidden = ['owner_id','created_at','updated_at','deleted_at'];
  protected $dates = ['deleted_at'];

  public function transactions() {
    return $this->belongsTo(Transaction::class,'id','account_id');
  }

	public function balance() {
		return $this->belongsTo(CurrentBalance::class,'id','account_id');
	}
}
