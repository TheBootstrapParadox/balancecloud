<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TransactionName extends Model
{
  use HasUuids, SoftDeletes;
  public $incrementing = false;
  protected $fillable = ['name','user_id'];
  protected $hidden = ['user_id','created_at','updated_at','deleted_at'];
  protected $casts = [
    'deleted_at' => 'datetime',
  ];

  // Relationships
  public function transactions() {
    return $this->hasMany(Transaction::class);
  }
}
