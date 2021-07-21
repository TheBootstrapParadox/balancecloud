<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

use Uuid;


class TransactionName extends Model
{
  use SoftDeletes;
  public $incrementing = false;
  protected $fillable = ['name','user_id'];
  protected $hidden = ['user_id','created_at','updated_at','deleted_at'];
  protected $dates = ['deleted_at'];

  public function touch() {
      $this->touched_at = now();
      $this->save();
  }

  // Set default uuid when creating a Transaction Note
  public static function boot() {
     parent::boot();

     static::creating(function ($instance) {
        $instance->id = Uuid::generate()->string;
     });
  }

  // Relationships
  public function transactions() {
    return $this->hasMany(Transaction::class);
  }
}
